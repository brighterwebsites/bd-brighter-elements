# Decisions — bd-brighter-elements

Append-only. Newest at the bottom. Generic decisions only (public repo); site-specific decisions live in the
private servers repo.

## 2026-08 — Form elements and CPT submission action untracked
Form elements, macros, presets and the CPT Form Submission action were unused. Untracked, kept locally via
`.gitignore`. The option `brighter_cpt_submission_configs` is left as a harmless orphan.

## 2026-08 — Client-specific elements kept out of the plugin
`Gallery`, `Hero_Image_Gallery`, `Scrolling_Marquess_` untracked. The plugin ships generic elements only.

## 2026-08 — Public repo, placeholders only
Nothing identifying goes in tracked files: no hostnames, usernames, key paths, client names or client data.

## 2026-09/10 — deploy-wp is the only deploy path
BDE is the `bd-brighter-elements` deploy-wp component (servers project). Sites are enabled one by one after an audit.

## 2026-10-17 — CLAUDE.md + docs/ added
CLAUDE.md is the Claude-side rule source for this repo. `docs/` holds CHANGELOG, generic TODO and decisions.
Live status is on the board card.

## 2026-10-17 — Release versioning is mandatory and CI-enforced (1.1.0)
Every site reported `Version: 1.0` while running different code. `plugin.php` `Version:` + `BDE_VERSION` is the single
release number (semver), bumped with a CHANGELOG entry on every PR into master that touches shipped code, enforced by
`.github/workflows/version-check.yml`. Per-file `// vX.Y` headers stay as change markers only.

## 2026-10-17 — Scos_Faqs gets a pluggable "Query provider" mode (1.2.0)
Need: FAQs on product single + term archive templates, picked per term, with schema.
- A filter-based provider registry (`bde_scos_faq_providers`), plus one built-in provider that reads a term
  relationship field across ordered taxonomies.
- Term matching = **union, most specific taxonomy first**, deduped, capped. Intersection rejected (usually empty);
  "most specific only" rejected (drops category FAQs).
- **Rejected:** registering product taxonomies on the FAQ post type (pollutes Woo term counts and layered nav).
- **Schema:** render-time collection, FAQPage printed as a separate JSON-LD block in the footer. The head graph only
  walks the queried post's own `_breakdance_data`, so templates and archives get nothing otherwise.

## 2026-10-18 — Builder detection via Breakdance helpers (`Builder_Context`), not `BREAKDANCE_BUILDER`
Breakdance never defines `BREAKDANCE_BUILDER`. `BrighterElements\Builder_Context::is_builder()` /
`is_front_end()` instead. Placeholders only in the builder; never output in AJAX/REST/cron renders. Shipped in 1.2.1.

## 2026-10-18 — Footer FAQPage stays a separate block; link it by `@id` (recommendation to SCOS)
Merging render-time FAQs into the head graph needs output buffering, which is fragile with LiteSpeed. The footer
FAQPage should carry `url` + `isPartOf` → WebPage `@id`. SCOS owns the change.

## 2026-11-25 — Bw_copy_text added, visible_text dropped (1.3.0)
Built in Element Studio. `visible_text` duplicated `copy_text`. Class kept as `bw-copy` and folder `bw_copy_text` so
existing selectors keep working. Minimal default styling; per-site styling via Breakdance selectors.

## 2026-12-19 — Ops notes and work log moved out of the public repo
Per-site rollout status, client issues and the billing work log were in `docs/`, which is public and ships to every
client site. Moved to the private servers repo; history rewritten to remove them.

## 2026-12-23 — Markup fixes for SCOS-rendered elements go in SCOS
Context: Lighthouse flagged "Image elements do not have explicit width and height" on the platform logo in
`Scos_Review_Card` and `Scos_Aggregate_Review`. Neither element outputs an `<img>`: the markup comes from the SCOS
renderers. Platform logos are SVG, which have no stored dimensions, so `wp_get_attachment_image()` emitted none.
Decision: fixed in SCOS (PR #354, `Platform_Logo` helper reads the size from the SVG root tag), no BDE change or
version bump. BDE CSS already sets the logo height (`height: auto`), so the attributes do not change the display size.
Why: one fix covers every consumer of the renderers (shortcodes, project reviews), not just the Breakdance elements.
