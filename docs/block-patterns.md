# Block Patterns — How the Pages Are Built

**Decision (2026-11-29):** pages are assembled from **block patterns**, so the
client can insert sections and edit text in the normal WordPress editor.

This is the mechanism that makes the whole project work. WordPress was chosen
over Next.js specifically so the client could maintain the site himself — if the
pages were raw HTML, that reason would collapse.

---

## Why not raw HTML

The first test page was created with `wp post create --post_content="<html>"`.
It rendered perfectly, but WordPress stored it as **one Classic block containing
raw HTML**.

From the client's point of view, editing that page means staring at markup like:

```html
<section class="ae-interior-hero">
  <div class="ae-hero__scrim"></div>
```

That is not something a non-technical user can maintain. Rendering correctly is
not the same as being editable.

The pattern-built page, by contrast, produces **104 real blocks** — 15 headings
and 43 paragraphs the client can click straight into.

---

## The twelve patterns

| Slug | What it is | Used on |
|---|---|---|
| `home-hero` | Full-bleed dark hero, two CTAs | Home |
| `trust-bar` | Four credibility statistics | Home |
| `about-vision` | Company summary + vision & mission | Home, Company |
| `services-index` | Nine service cards with links | Home, Services |
| `projects-grid` | Three project cards with meta row | Home, Projects |
| `interior-hero` | Compact hero + breadcrumb | all interior pages |
| `service-overview` | Narrative + technical data card | service pages |
| `scope-cards` | Six numbered work packages | service pages |
| `methodology-steps` | Four numbered stages | service pages |
| `related-services` | Three cross-links | service pages |
| `contact-details` | Address, phone, email, map | Contact |
| `cta-band` | Navy band with amber button | most pages |

All are registered under the category **"Abdul Engineering sections"**.

---

## Two problems found while building this

Both were invisible from PHP syntax checks and only appeared when a real page
was rendered.

### 1. Patterns in `patterns/` were never registered

WordPress automatically scans a theme's `patterns/` folder — **but only for
block themes**. Kadence is a classic theme, so `wp_is_block_theme()` returns
`false` and the folder is silently ignored.

Nothing was logged. The patterns simply did not exist.

**Fix:** register them explicitly in `functions.php` via
`register_block_pattern()`, reading each file with output buffering. This also
works regardless of theme type, which is more robust than relying on
auto-discovery.

### 2. WordPress wraps pattern content in an extra container

When a pattern is inserted, each `wp:group` gets wrapped:

```html
<div class="wp-block-group ae-card-grid">
  <div class="wp-block-group__inner-container is-layout-flow">   <!-- extra -->
    <div class="wp-block-group ae-card"> ... </div>   <!-- ×6 -->
  </div>
</div>
```

Two consequences:

- **The grid saw one child instead of six**, so all six scope cards stacked in a
  single column rather than forming a 3×2 grid.
- **The data-card header text rendered invisible** — white text on navy was
  being overridden because the wrapper did not inherit the colour.

**Fix:** `display: contents` on the wrapper for every component that is a
flex/grid container, plus explicit `color: inherit` on
`.wp-block-group__inner-container`. See section 0 of `components.css`.

A `@supports not (display: contents)` fallback is included for older browsers.

---

## File permissions matter

The pattern files were created with mode `600` (owner-only). WordPress runs as
`www-data`, so it could not read them — another silent failure.

If patterns stop appearing after you create or edit files, check this first:

```bash
find wp-content/themes/abdul-engineering -type f -exec chmod 644 {} \;
find wp-content/themes/abdul-engineering -type d -exec chmod 755 {} \;
```

---

## How to use a pattern

**In the editor:** click **+** → **Patterns** → **Abdul Engineering sections** →
pick a section.

**Rebuilding a page from the CLI** (useful for bulk work):

```bash
cd /Users/mac/Work/Personal/abdul-rahman-web/docker
docker compose run --rm wpcli wp eval '
$reg = WP_Block_Patterns_Registry::get_instance();
$out = "";
foreach (["interior-hero","service-overview","scope-cards","methodology-steps","cta-band"] as $s) {
  $p = $reg->get_registered("abdul-engineering/".$s);
  if ($p) $out .= $p["content"] . "\n\n";
}
echo wp_insert_post([
  "post_type" => "page",
  "post_title" => "Page title",
  "post_name" => "page-slug",
  "post_status" => "draft",
  "post_content" => $out,
]);
'
```

---

### 3. Kadence overrides button colours inside our buttons

A `core/button` block renders as **two nested elements**:

```html
<div class="wp-block-button ae-btn ae-btn--primary">
  <a class="wp-block-button__link wp-element-button">Label</a>
</div>
```

Kadence styles the inner `<a>` with its own blue (`rgb(43,108,176)`), padding
and radius. Styling only the outer div produced an amber frame with a
mismatched blue button floating inside it and a visible white gap.

**Fix:** the outer div is reduced to a bare wrapper (`background: none;
border: 0; padding: 0`) and all visual styling is applied to the inner
`<a>`. See section 3 of `components.css`.

### 4. Draft pages return 404 to anonymous visitors

Not a bug, but it cost time: a page with `post_status = draft` returns a 404
to anyone not logged in. Testing a draft URL therefore measures the *404 page*,
and every component count comes back zero — which looks exactly like a broken
pattern.

Publish the page, or log in, before measuring.

---

## Verified

| Check | Result |
|---|---|
| Patterns registered | 12 of 12 ✅ |
| PHP syntax, all patterns | clean ✅ |
| Home page from patterns | 11 cards, 3 projects, 4 stats, hero ✅ |
| Contact page from patterns | hero + data card + map ✅ |
| Buttons | amber bg, navy text, 4px radius ✅ |
| Overflow @390/768/1024/1440/1920 | none, both pages ✅ |
| JS errors | none ✅ |

The WordPress block editor renders inside an `iframe[name="editor-canvas"]`.
Selectors run against the top-level page find zero blocks and look like a
failure when nothing is wrong. Also use `waitUntil: 'domcontentloaded'` — the
editor polls continuously and `networkidle` never fires.

---

## Decision: free blocks + locked structure

**Chosen: pages are built from freely-editable blocks, with the top-level
sections locked (`remove` + `move`).**

### Why blocks and not custom fields

Custom fields would have been more rigid and harder to break. Rejected because:

**The service list is not confirmed.** Brief section 7 states the nine services
are still unconfirmed with the client. Custom fields would hard-code that list
into PHP — so "I actually only offer seven" or "add one more" becomes a coding
job instead of a click.

**The client is a mobile developer.** A technical user. He will not be
intimidated by the block editor, and is likely to *want* to rearrange things.
Custom fields would feel restrictive to someone like that.

**Editing feedback.** With blocks he sees the result as he types. With custom
fields he fills a form and has to preview separately.

### Why the structure is locked anyway

Free blocks carry a real risk: one misplaced drag can nest a section inside
another and break the layout — and a first-time WordPress user will not know how
to undo it. That is not a theoretical risk for a non-technical client.

Locked at section level means the client **can**:

- Edit every piece of text by clicking it
- Replace images
- Change button links and labels
- Insert additional sections from the pattern library

And **cannot** accidentally:

- Delete a whole section
- Drag a section somewhere that breaks the page

**Accepted trade-off:** if the client later wants a genuinely different page
structure, he must ask. Judged worth it to keep 15 pages intact.

### How to unlock

Select the section in the editor. The block toolbar shows an **Unlock** button
(visible only on locked blocks — this is how you confirm a section is locked).

To unlock permanently, remove `"lock":{"remove":true,"move":true},` from the
top-level `wp:group` comment in the relevant file in `patterns/`.

---

## Verified in the real editor

Not just "the attribute is stored" — the actual editor behaviour was checked in
a headless browser logged in as `admin`:

| Check | Result |
|---|---|
| Editor canvas loads | yes ✅ |
| Blocks rendered in editor | 104 ✅ |
| Top-level sections carrying `lock` | 5 of 5 ✅ |
| Toolbar shows **Unlock** on a locked section | yes ✅ |
| `Backspace` on a locked section | block count unchanged (104 → 104) ✅ |

**Note for future debugging:** the WordPress block editor renders inside an
`iframe[name="editor-canvas"]`. Selectors run against the top-level page will
find zero blocks and look like a failure when nothing is wrong. Also use
`waitUntil: 'domcontentloaded'` — the editor polls continuously and
`networkidle` never fires.

---

## Still to do

- **The remaining sections are not yet patterns.** Projects grid, related
  services, footer, and the Home page sections still need building.
- **Patterns are locked at section level only.** Blocks *inside* a section are
  freely movable — a client can still rearrange text within a section, which is
  intended.
