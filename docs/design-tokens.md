# Design Tokens — Reference

**Source of truth:** `wp-content/themes/abdul-engineering/assets/css/tokens.css`
**Derived from:** the approved design system (project brief §5) and the Stitch mockup.

This document exists so that the token values are readable without opening CSS.
**If you change a value in one place, change it in both.** Drift between these
two is the most likely way this project loses visual consistency.

---

## Colour

| Token | Value | Use |
|---|---|---|
| `--ae-navy` | `#0A1A2F` | Primary. Dark bands, headings, body text. |
| `--ae-slate` | `#1E293B` | Secondary. Table headers, sub-structures. |
| `--ae-amber` | `#F59E0B` | **CTA buttons only.** Never decorative. |
| `--ae-amber-hover` | `#D97706` | Amber hover state. |
| `--ae-neutral` | `#64748B` | Muted text, metadata, units. |
| `--ae-canvas` | `#F8F9FF` | Page background. |
| `--ae-border` | `#E2E8F0` | 1px hairline borders. |

### The amber rule

Amber is the only accent colour, and it is **reserved for primary calls to
action**. The design system is explicit: using amber decoratively destroys its
ability to signal "this is the action". If a section needs visual interest, use
a tonal surface step or a hairline border — not amber.

Status chips use green/amber/red, not the brand amber, for the same reason.

---

## Typography

| Role | Font | Size / line-height | Tracking |
|---|---|---|---|
| Hero | Manrope 700 | 48 / 56 (32 / 40 mobile) | −0.02em |
| H1 | Manrope 700 | 36 / 44 | −0.015em |
| H2 | Manrope 600 | 24 / 32 | −0.01em |
| H3 | Manrope 600 | 20 / 28 | — |
| Body large | Inter 400 | 16 / 26 | — |
| Body | Inter 400 | 14 / 22 | — |
| Body small | Inter 400 | 13 / 18 | — |
| Eyebrow | Inter 700 | 11 / 16, uppercase | +0.12em |
| Label | Inter 600 | 12 / 16 | +0.04em |

**Tabular figures are mandatory** wherever numbers appear (`.ae-tabular`,
`.ae-data-card`, tables). This is a stated requirement of the design system so
that units and figures align in columns.

---

## Spacing, grid, shape

| Token | Value |
|---|---|
| Spacing rhythm | 4 / 8 / 16 / 24 / 40 px |
| Container max-width | 1440px |
| Desktop margin | 3rem |
| Tablet margin | 2rem |
| Mobile margin | 1rem |
| Gutter | 1.5rem |
| Corner radius | **4px** (chips 2px) |
| Pills / circles | **Forbidden** (except 8px status dots) |

---

## Elevation

The design system **rejects drop shadows**. Elevation is expressed through:

1. 1px hairline borders
2. tonal surface steps (`#FFFFFF` → `#F8FAFC` → `#F1F5F9` → `#0A1A2F`)
3. border colour shifting to navy on hover

The single permitted shadow is `--ae-shadow-overlay`, used only for the
floating WhatsApp button and dropdown overlays.

---

## Motion

Exactly one animation: a subtle fade-in on scroll (`.ae-reveal`), implemented in
`assets/js/reveal.js`.

Content is visible by default. The hiding only activates once JavaScript has
confirmed it can reveal again — so a JS failure degrades to a fully visible
page rather than a blank one. `prefers-reduced-motion` disables it entirely.

---

## Bugs found and fixed during initial build

Recorded here because they are the kind of thing that silently recurs.

### 1. `box-sizing: content-box` caused horizontal scroll on every page

**Symptom:** page scrolled sideways; document width 1536px in a 1440px viewport.
**Cause:** `.ae-container` had `max-width: 1440px` plus `padding-inline: 3rem`.
Under `content-box`, padding is *added* to the max-width, producing a 1536px
content box.
**Fix:** global `*, *::before, *::after { box-sizing: border-box; }` in
`tokens.css`.
**Why it mattered:** this would have affected all 15 pages, and would have been
easy to misdiagnose as a Kadence problem.

### 2. Grid columns had no `min-width: 0`

**Symptom:** a long unbroken technical identifier (e.g. `DNV-ST-F101`) could
force a grid wider than its container.
**Fix:** `min-width: 0` on grid children plus `overflow-wrap: anywhere` on
text-bearing elements.

### 3. Placeholder markers were invisible on navy bands

**Symptom:** the dashed amber placeholder box rendered dark-on-dark inside the
hero and CTA band.
**Fix:** a dark-surface variant that flips the text to `#FCD34D`.

---

## Verification status

### Verified in a standalone browser (headless Chromium)

The service detail template was rendered at 390 / 768 / 1024 / 1440 / 1920px:

- `document.scrollWidth === window.innerWidth` at every width (no overflow)
- zero JavaScript errors
- Manrope and Inter both resolve

### Verified inside WordPress — 2026-11-29

This was the open question: Kadence ships its own CSS variables and might
override our tokens. It does not. Measured on a real page with Kadence active:

| Check | Result |
|---|---|
| `--ae-navy` resolves | `#0a1a2f` ✅ |
| `--ae-amber` resolves | `#f59e0b` ✅ |
| `--ae-radius` resolves | `4px` ✅ |
| Body background | `rgb(248,249,255)` = canvas ✅ |
| Body font | Inter ✅ |
| `box-sizing` | `border-box` ✅ |
| Hero background | `rgb(10,26,47)` ✅ |
| CTA button | bg `rgb(245,158,11)`, text `rgb(10,26,47)` ✅ |
| Card border | `rgb(226,232,240)` hairline ✅ |
| Horizontal overflow @1440 and @390 | none ✅ |
| PHP fatal / parse errors | none ✅ |
| JS errors | none ✅ |

All three stylesheets load in the correct order:
Kadence → `tokens.css` → `components.css`.

**Kadence's own palette remains defined** (`--global-palette1: #2B6CB0`, a blue)
but is unused by our components, so it does not affect the design. If a Kadence
block is ever added to a page, it will pick up that blue — worth watching.

### Fixed after seeing a real page

Two issues only appeared once the theme ran inside WordPress, not in the static
preview:

1. **Kadence constrained the content width**, boxing the navy hero and CTA band
   inside a white column instead of letting them run edge-to-edge.
2. **Kadence printed its own page title**, duplicating the heading our hero
   already provides.

Both are now forced per-page in `functions.php` via the `get_post_metadata`
filter, so new pages inherit the correct layout automatically.
