# Local Setup — WordPress in Docker

**Status: WORKING.** Verified on 2026-11-29. WordPress 7.1.5 + Kadence 1.6.0.1 +
the `abdul-engineering` child theme are running at <http://localhost:8080>.

---

## Current state

| | |
|---|---|
| Site | <http://localhost:8080> |
| Admin | <http://localhost:8080/wp-admin> |
| Username | `admin` |
| Password | `localdev123` (local only — never reuse) |
| WordPress | 7.1.5 |
| Theme | Kadence 1.6.0.1 (parent) + `abdul-engineering` (child, active) |
| Plugins | Akismet, Hello Dolly (WordPress defaults — both inactive) |

Pages created so far: Home, Company, Services, Projects, Contact, plus a
`PIMS Test` page used to verify the theme renders correctly.

---

## Why Docker

PHP, MySQL, Composer and WP-CLI are all absent from this Mac. Installing them
natively via Homebrew works, but leaves a database server running in the
background and a PHP version you then have to keep aligned with whatever the
host eventually runs.

Docker keeps all of it in a container you can delete.

---

## Prerequisite — Docker Desktop must be running

Docker Desktop.app was installed but had never completed first-run setup, so
the daemon socket did not exist. It has now been started once. If you reboot
and the site stops responding, check this first:

```bash
docker info --format '{{.ServerVersion}}'
```

If that errors instead of printing a version, open Docker Desktop and wait for
the whale icon in the menu bar to stop animating.

---

## Start / stop

```bash
cd /Users/mac/Work/Personal/abdul-rahman-web/docker

docker compose up -d      # start
docker compose ps         # check status
docker compose down       # stop, keep all data
docker compose down -v    # stop and DESTROY data (full reset)
```

---

## WP-CLI

The `wpcli` service shares the same `wp_core` volume as the web container, so it
sees one identical WordPress install.

**Important:** pass the `wp` prefix explicitly. The image's entrypoint only
auto-wraps *valid* wp-cli subcommands, and `core` is not one of them — so
`wpcli core version` fails with `core: not found` while
`wpcli wp core version` works.

```bash
docker compose run --rm wpcli wp core version
docker compose run --rm wpcli wp theme list
docker compose run --rm wpcli wp post list --post_type=page
docker compose run --rm wpcli wp plugin list
```

---

## Pitfalls hit during setup

Recorded because each cost real time, and two of them failed *silently*.

### 1. Volume paths are relative to the compose file, not the project root

The compose file lives in `docker/`, but the theme lives in
`../wp-content/`. The first version used `./wp-content`, so Docker **silently
created an empty directory** at `docker/wp-content/` and bind-mounted that
instead. The result: WordPress ran fine, but the child theme did not exist as
far as the container was concerned — with no error message anywhere.

**Rule:** every bind mount in `docker-compose.yml` is relative to `docker/`.
`wp-content` is `../wp-content`, and `uploads.ini` is `./uploads.ini`.

### 2. A named volume over the whole of `/var/www/html` masks anything inside it

Mounting `wp_core:/var/www/html` means Docker copies the image's own
`wp-content` into the volume on first run. That copy then sits *on top of*
where the bind mount would appear.

This is why `wp_core` is shared between the `wordpress` and `wpcli` services
rather than giving each its own core — and why the bind mount for `wp-content`
must be listed explicitly after it.

### 3. Kadence constrains content width and prints its own page title

Discovered by rendering a real page, not by reading docs.

- Kadence wrapped our sections in a constrained container, so the navy hero and
  CTA band were boxed in a white column instead of running edge-to-edge.
- Kadence printed the page title, and our hero printed it again — a duplicated
  heading.

Both are now forced per-page in `functions.php` via the `get_post_metadata`
filter, so every new page is correct by default and the client does not have to
remember a setting.

---

## Common commands

| Task | Command |
|---|---|
| Shell into WordPress | `docker compose exec wordpress bash` |
| Check PHP syntax | `docker compose exec wordpress php -l wp-content/themes/abdul-engineering/functions.php` |
| Reset permalinks | `docker compose run --rm wpcli wp rewrite flush --hard` |
| Fix file ownership | `docker compose exec wordpress chown -R www-data:www-data /var/www/html/wp-content` |

---

## Things that will bite you

**Port 8080 already in use.** Change `WP_PORT` in `.env`.

**"Error establishing a database connection".** The `db` container is not ready.
`docker compose restart wordpress`.

**File permission problems.** The WordPress container runs as `www-data`
(uid 33). If you edit theme files as your macOS user, the container may not be
able to write (e.g. uploading media). Fix with the `chown` command above.

**Editing files.** `wp-content/` is bind-mounted from the project root, so edit
theme files directly on the Mac with your normal editor. Changes appear
immediately — no rebuild.

---

## What is deliberately NOT here

- **No production configuration.** Local development only; credentials are throwaway.
- **No SSL.** Local HTTP only.
- **No caching plugin.** Add one only when measuring performance in Phase 3.
- **No page builder.** Kadence's block layouts plus the child theme cover the
  design; see `docs/theme-choice.md`.

---

## Pitfall 4 — WordPress pretty permalinks 404 on nested pages

**Symptom:** every URL except the site root returned 404, including
`/services/feasibility-study/`.

**Cause:** the official `wordpress` image ships Apache with

```
<Directory /var/www/>
    AllowOverride None
</Directory>
```

With `AllowOverride None`, Apache ignores `.htaccess` entirely. WordPress writes
`.htaccess` and reports success, but nothing reads it.

**First fix attempt — did not work.** Mounting a drop-in into
`/etc/apache2/conf-enabled/`. Apache loads `conf-enabled/*.conf` at line ~222 of
`apache2.conf`, but the `<Directory /var/www/>` block is at line ~170. The
original directive therefore wins.

**Working fix:** mount a replacement vhost into
`/etc/apache2/sites-enabled/000-default.conf`, which `apache2.conf` includes at
line ~225 — *after* the Directory block. See `docker/apache-vhost.conf`.

Verify with:

```bash
docker compose exec wordpress apache2ctl -S
```

## Pitfall 5 — CPT rewrite rules hijacking page URLs

**Symptom:** after deleting the legacy `service` CPT entries, all nine
`/services/<slug>/` URLs returned 404 even with permalinks fixed.

**Cause:** the theme registered a `service` custom post type with
`rewrite => ['slug' => 'services']`. Its rewrite rule `services/([^/]+)`
matched first and captured every nested service URL, so the ordinary pages
never got a chance to resolve.

**Fix:** the `service` and `project` custom post types were removed entirely.
Service pages are now ordinary child pages under `/services/`. This also
removed the collision between the CPT slug and the "Services" page slug.

If a similar problem appears, inspect the rule order with:

```bash
docker compose run --rm wpcli wp rewrite list --format=table
```
