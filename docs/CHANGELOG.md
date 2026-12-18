# Changelog — Brighter BD Elements

The release number is the `Version:` header in `plugin.php` (mirrored in `BDE_VERSION`). Semver:
- **patch** (1.1.x): fixes, CSS tweaks, no new controls
- **minor** (1.x.0): new element, new control or mode, new hook
- **major** (x.0.0): removed or renamed element/class/property path (breaks saved Breakdance data or SCOS schema)

Every PR into master that touches `plugin.php`, `elements/` or `includes/` bumps the version and adds an entry
here under a `## <version> — <date>` heading. CI (`.github/workflows/version-check.yml`) enforces both.

## 1.4.0 — 2026-12-19

Legacy element fixes from the BDE audit (SCOS #367). No classes renamed, no property paths changed.

- `Scos_Aggregate_Review`: new **Empty Star Color** control (`design.stars.color_empty`). Default stays `#d8d8d8`.
- `Scos_Breadcrumbs`: removed the typography macro printed outside any selector (invalid CSS). The **Links** Color and
  Hover Color controls now apply (they were never read). Builder placeholder when SCOS breadcrumbs aren't available.
- `Scos_Tldr`: builder placeholder when the `[tldr]` shortcode isn't available (SCOS off). Front end still prints nothing.
- `Scos_Review_Card`: container padding, borders and margin were output twice; now once. `simpleLayout` now applies to
  the card only (was wrapper + card). "Connected" removed from the Mode dropdown (never implemented); saved
  `connected` instances keep the builder placeholder.
- `Text_Extended`, `Definition`, `Summary`, `Description_Text`: removed `default.css` rules on `.breakdance .bde-text`.
  They leaked onto Breakdance core Text elements (at higher specificity than site selectors). Core Text's own default CSS
  is identical, so Text_Extended looks the same. Class `bde-text` kept: renaming breaks saved pages.
- `Description_Text`: `<dt>` was closed with `</td>`.
- `Bw_copy_text`: "Copied to clipboard" is announced to screen readers via a shared `role="status"` live region.
  Dropped the unused `data-copy` read and the empty, invalid `.%%SELECTOR%%` rule in css.twig.

After deploying: `wp breakdance clear_cache` and purge LiteSpeed (Breakdance caches default CSS per post).

## 1.3.1 — 2026-11-25

- `Bw_copy_text`: `::before` "Click to Copy!" label gets `margin-right: 5px` so it no longer butts against the text.

## 1.3.0 — 2026-11-25
- New element **Bw_copy_text** (`elements/bw_copy_text/`, class `Bwcopytext`): click-to-copy text. Built in Element Studio
  on brighterwebsites.com.au and pulled into the repo. One control, `content.text.copy_text`; the element renders it and
  copies its text on click or Enter/Space (`role="button"`, `tabindex="0"`). `::before` shows "Click to Copy!", `::after`
  shows "Copied!" for 1.8s via `.is-copied`. Default CSS is the minimum; style it with Breakdance selectors.
- Removed the unused `visible_text` control from the Element Studio draft before release (the template never rendered it).

## 1.2.1 — 2026-10-18
- Fix: builder detection. The SSR elements checked a `BREAKDANCE_BUILDER` constant that Breakdance never defines,
  so builder-only placeholders never showed in the builder. New `BrighterElements\Builder_Context` uses Breakdance's
  `isRequestFromBuilderSsr()` / `isRequestFromBuilderIframe()`. Applies to Scos_Faqs, Scos_Review_Card, Scos_Aggregate_Review.
- Scos_Faqs: visitors no longer see the builder hint ("In the builder, provider FAQs only resolve…") when Hide if no FAQs
  is off; they get "No FAQs found." Non-SSR AJAX, REST and cron renders print nothing, which fixes Breakdance's
  "Unexpected output during AJAX request" error. `scos_faq_ids_rendered` fires on real page views only.

## 1.2.0 — 2026-10-17
- Scos_Faqs: new **Query Provider** source mode. Controls: Provider (dropdown), Provider args (query string), Max FAQs.
  Providers come from `BrighterElements\Faq_Providers` and the `bde_scos_faq_providers` filter. Final IDs pass
  through `bde_scos_faq_provider_ids`.
- Built-in provider `bde_related_terms`: FAQs from a term field (e.g. ACF relationship `related_faqs`) across
  ordered taxonomies. Union, most specific first, deduped, published only, capped. Optional `parents=1`.
  Context = loop post, otherwise the queried post or term.
- Scos_Faqs: **Hide if no FAQs** toggle (all modes). The front end renders nothing; the builder keeps a placeholder.
- Scos_Faqs: fires `do_action( 'scos_faq_ids_rendered', $ids, $context )` after a front-end render with schema on.
  FAQ schema for templates and archives needs the matching SCOS listener; without it the FAQs still display.

## 1.1.0 — 2026-10-17
- Versioning made consistent: single release number in `plugin.php` + `BDE_VERSION` constant, this changelog,
  and a CI check. The old `// v0.3.4` comment in `plugin.php` is gone.
- Sites deployed before this release all report `Version: 1.0` despite running different code. Use
  `deploy-wp --status bd-brighter-elements` for the deployed commit per site.
- Docs: CLAUDE.md, README, docs/ (TODO, decisions, work-log, changelog).
- Includes 029a99e (2026-10-04, previously tagged `// v0.3.5` only): `Definition`, `Definitions_Box`,
  `Description_Text`, `Extended_Wrapper`, `Section_Simple` and `Summary` hidden from the builder Add panel
  (`addPanelRules` → `alwaysHide`). They are still registered, so existing pages keep rendering.

## 1.0 — before 2026-10-17
Unversioned history. Everything up to master c406244 (2026-08-25). See git log.
