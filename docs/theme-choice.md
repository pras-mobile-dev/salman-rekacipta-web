# Theme Decision — Why Kadence

**Decision: Kadence + a child theme.**

Recorded here because the reasoning matters more than the verdict, and because
"why not Bricks, it's better?" is a fair question that deserves an answer on
the record.

---

## The options considered

| | Block theme (custom) | Bricks | **Kadence** |
|---|---|---|---|
| Cost | Free | ~$99/yr, recurring | Free (Pro ~$60/yr, **not needed**) |
| Client edits content | Site Editor | Bricks builder | Native WordPress editor |
| Weight | Lightest | Light | ~40 KB CSS, no jQuery |
| Who maintains it | You, forever | You + licence renewals | You, but the UI is standard |
| Learning curve for you | **Steepest** | Moderate | Lowest |

---

## Why Kadence wins here

### 1. The client must be able to edit the site themselves

This is the stated reason WordPress was chosen over Next.js. It is therefore the
single most important constraint.

With Kadence, the client edits in the normal WordPress editor. Every WordPress
tutorial, YouTube video and forum answer they will ever find applies directly.
With Bricks, they must learn Bricks' own interface, and those results are far
thinner.

A custom block theme is even worse on this axis: it works, but *you* are the
only person who understands how it is assembled.

### 2. Bricks is a recurring cost the client did not agree to

A ~$99/year licence is a real, permanent cost. The brief is explicit that domain
and hosting are already outside the fee, and that maintenance is out of scope.
Adding another annual charge the client must pay — for a site that is meant to
cost Rp1.000.000 once — is not a decision to make on their behalf.

### 3. A custom block theme is the wrong thing to learn on

You have not built a WordPress site before. Writing a block theme from scratch
means simultaneously learning WordPress, the block API, `theme.json`, and PHP
templating. That is the highest-risk path to the same visual result.

A child theme gives you one CSS file for the design tokens and lets Kadence
handle the parts that are genuinely hard (navigation, responsive behaviour,
editor integration).

### 4. Performance is achievable

The brief warns against promising PageSpeed 90+. Agreed — and Kadence does not
make it impossible either. What gets a light theme to a good score is: few
plugins, optimised images, caching, and no page-builder bloat. Kadence leaves
that achievable. A double page builder (as the reference site uses) does not.

---

## The honest trade-offs

**Kadence's block layouts are less pleasant to build with than Bricks.** Bricks
is a better piece of software. If this were a site you would maintain for years
at a healthy rate, Bricks would be the better call.

**We are still depending on a third-party theme.** If Kadence changes direction,
you are affected. Mitigated by the child theme: your CSS and templates live in
`abdul-engineering/`, and only the layout scaffolding comes from Kadence.

**Kadence ships its own CSS variables** which may override some design tokens.
This has not been verified yet — see the verification note in
`docs/design-tokens.md`. It is a solvable problem (specificity or `theme.json`),
but it is not yet solved.

---

## What we are deliberately NOT doing

- **Not using Elementor or WPBakery.** The reference site runs both at once plus
  WooCommerce, producing 136 KB of HTML. The brief explicitly says not to copy
  this. We are not.
- **Not adding a page builder on top of Kadence.** Kadence's own block layouts
  plus the child theme cover the approved design.
- **Not installing WooCommerce.** This site does not sell anything.

---

## Plugin policy

The brief says minimise plugins. Concretely, for this build:

| Need | Choice | Why |
|---|---|---|
| SEO | **Rank Math *or* Yoast — one, not both** | Never run both; they conflict. Decision deferred until Phase 3. |
| Caching | Deferred to Phase 3 | Pointless to optimise before content exists |
| Forms | **None** | Out of scope. Contact page uses `mailto:` and WhatsApp. |
| Security | Cloudflare WAF + login hardening | No plugin needed at this stage |
| Backups | Deferred | Belongs with the hosting decision |

Anything not on this list needs a reason before it gets installed.
