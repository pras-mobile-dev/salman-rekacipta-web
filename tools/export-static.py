#!/usr/bin/env python3
"""
Static site exporter for PT. Salman Solusi Rekacipta (WordPress -> dist/).

Crawls all 16 WordPress pages from the running local Docker stack
(http://localhost:8080), downloads all referenced local CSS/JS/images/fonts/PDFs
into `dist/`, and rewrites `http://localhost:8080` to root-relative URLs so
the exported `dist/` folder can be deployed directly to Vercel.
"""

from __future__ import annotations

import os
import re
import shutil
import urllib.error
import urllib.parse
import urllib.request
from pathlib import Path

BASE_URL = os.environ.get("WP_EXPORT_URL", "http://localhost:8080").rstrip("/")
OUT_DIR = Path("dist")

PAGES = [
    "/",
    "/company/",
    "/company/vision-mission/",
    "/company/certifications/",
    "/services/",
    "/services/feasibility-study/",
    "/services/pre-feed/",
    "/services/front-end-engineering-design/",
    "/services/detailed-engineering/",
    "/services/operation-support/",
    "/services/speciality-study/",
    "/services/field-engineering/",
    "/services/commissioning/",
    "/services/oil-gas-expertise/",
    "/projects/",
    "/contact/",
]

ASSET_PREFIXES = ("/wp-content/", "/wp-includes/")
TEXT_EXTENSIONS = {".html", ".css", ".js", ".svg", ".xml", ".txt", ".json"}


def fetch(url: str) -> bytes:
    req = urllib.request.Request(url, headers={"User-Agent": "SalmanStaticExporter/1.0"})
    with urllib.request.urlopen(req, timeout=20) as resp:
        return resp.read()


def clean_local_urls(text: str) -> str:
    text = text.replace(BASE_URL + "/", "/")
    text = text.replace(BASE_URL, "")
    text = text.replace(BASE_URL.replace("/", r"\/") + r"\/", r"\/")
    text = text.replace(BASE_URL.replace("/", r"\/"), "")
    return text


def strip_wp_dynamic_head(html: str) -> str:
    # Remove WordPress-only dynamic endpoints that do not exist on static hosting.
    patterns = [
        r'<link[^>]+rel=["\'](?:https://api\.w\.org/|EditURI|wlwmanifest|pingback)["\'][^>]*>\s*',
        r'<link[^>]+type=["\']application/rss\+xml["\'][^>]*>\s*',
        r'<link[^>]+rel=["\']alternate["\'][^>]+wp-json[^>]*>\s*',
    ]
    for pat in patterns:
        html = re.sub(pat, "", html, flags=re.IGNORECASE)
    return html


def extract_asset_paths(text: str) -> set[str]:
    paths: set[str] = set()
    # Match quoted attributes, CSS url(...), and escaped JSON strings
    raw_matches = re.findall(
        r'(?:https?://localhost:\d+)?(/(?:wp-content|wp-includes)/[^"\'\s\)<>\\]+)',
        text.replace(r"\/", "/"),
    )
    for m in raw_matches:
        path = m.split("#", 1)[0].split("?", 1)[0]
        if any(path.startswith(p) for p in ASSET_PREFIXES):
            paths.add(path)
    return paths


def save_file(rel_path: str, data: bytes) -> None:
    target = OUT_DIR / rel_path.lstrip("/")
    target.parent.mkdir(parents=True, exist_ok=True)
    target.write_bytes(data)


def main() -> None:
    if OUT_DIR.exists():
        shutil.rmtree(OUT_DIR)
    OUT_DIR.mkdir(parents=True, exist_ok=True)

    discovered_assets: set[str] = set()

    print(f"Exporting {len(PAGES)} pages from {BASE_URL} -> {OUT_DIR}/")
    for route in PAGES:
        url = BASE_URL + route
        raw = fetch(url).decode("utf-8", errors="replace")
        raw = strip_wp_dynamic_head(raw)
        raw = clean_local_urls(raw)
        discovered_assets.update(extract_asset_paths(raw))

        rel = route.strip("/")
        out_path = f"{rel}/index.html" if rel else "index.html"
        save_file(out_path, raw.encode("utf-8"))
        print(f"  [page] {route} -> {out_path}")

    # Export 404 page
    try:
        fetch(BASE_URL + "/non-existent-404-page/")
    except urllib.error.HTTPError as err:
        raw_404 = err.read().decode("utf-8", errors="replace")
        raw_404 = strip_wp_dynamic_head(raw_404)
        raw_404 = clean_local_urls(raw_404)
        discovered_assets.update(extract_asset_paths(raw_404))
        save_file("404.html", raw_404.encode("utf-8"))
        print("  [page] /404 -> 404.html")

    # Download assets recursively (CSS files can reference fonts/images)
    downloaded: set[str] = set()
    queue = sorted(discovered_assets)
    while queue:
        asset_path = queue.pop(0)
        if asset_path in downloaded:
            continue
        downloaded.add(asset_path)

        try:
            data = fetch(BASE_URL + asset_path)
        except Exception as exc:
            print(f"  [skip] {asset_path} ({exc})")
            continue

        ext = Path(asset_path).suffix.lower()
        if ext in TEXT_EXTENSIONS:
            text = clean_local_urls(data.decode("utf-8", errors="replace"))
            if ext == ".css":
                for nested in extract_asset_paths(text):
                    if nested not in downloaded:
                        queue.append(nested)
            data = text.encode("utf-8")

        save_file(asset_path, data)

    # Copy robots.txt if available
    try:
        robots = clean_local_urls(fetch(BASE_URL + "/robots.txt").decode("utf-8", "replace"))
        save_file("robots.txt", robots.encode("utf-8"))
    except Exception:
        pass

    # Copy root favicon.ico for browsers requesting /favicon.ico directly
    ico_src = Path("wp-content/themes/salman-engineering/assets/img/favicon.ico")
    if ico_src.exists():
        save_file("favicon.ico", ico_src.read_bytes())

    print(f"Done: {len(PAGES)} pages + {len(downloaded)} static assets exported to {OUT_DIR}/")


if __name__ == "__main__":
    main()
