# TODO — bd-brighter-elements

Generic, site-agnostic items only. This repo is public and `docs/` ships to client sites: per-site rollout status,
client issues and the work log live in the private servers repo (`docs/bde-ops-notes.md`) and on the board card.

## Scos_Faqs query providers (1.2.0) — SCOS follow-ups (wp-scos project)

1. **Link the footer FAQPage to the page.** `FAQ_Schema_Graph::print_footer_graph` outputs only `@type`, `@id`,
   `mainEntity`. Add `url` and `isPartOf: {"@id": <WebPage @id>}` so it joins the head graph by `@id`. Don't merge it
   into the head `<script>` with output buffering: the head prints at `wp_head` before the template renders, and
   buffering fights LiteSpeed.
2. **WebPage `@id` / `url` keep the query string** (`home_url($_SERVER['REQUEST_URI'])`), so `?utm_…` ends up in the
   `@id`. Use the canonical URL (as `FAQ_Schema_Graph::current_url()` does), otherwise fix 1's `isPartOf` won't match.
3. **CollectionPage is wrong on taxonomy archives:** `@id`/`url` use the post type archive link on term archives;
   `mainEntity` lists the latest posts of the post type rather than the term, always typed `BlogPosting`. Consider
   typing the WebPage node as `CollectionPage` on archives instead of a second node.
4. Minor: a second BreadcrumbList block can print in the body alongside the head graph's `#breadcrumb`.
- [ ] Rich Results Test on one product + one term archive after follow-up 1.

## Open

- [ ] **Deploy payload ships `docs/` and `scripts/`.** Proposed: `EXCLUDE="README.md docs scripts"`. Owner: servers project.
- [ ] **Breakdance CSS cache after a CSS change:** deploy-wp doesn't regenerate it. Run `wp breakdance clear_cache` +
      LiteSpeed purge after a BDE deploy; proposed to automate in deploy-wp. Owner: servers project.
- [ ] **Retire `scripts/` deploy tooling** (predates deploy-wp). Decider: Vanessa.
- [ ] **Add version headers** to elements without one: Accordion_Content_Extended, Definition, Definitions_Box,
      Description_Text, Extended_Wrapper, Scos_Breadcrumbs, Section_Simple, Summary, Text_Extended (on next edit).
- [ ] **Dev-notes capture file missing.** `.cursor/rules/bde-element-dev.mdc` writes to `.cursor/bde-elements-dev-notes.md`
      (gitignored). Decide whether that capture is still wanted.
- [ ] **Optional: branch protection on master** requiring the `version-check` status.
- [ ] **Legacy hidden text elements** (Text_Extended, Definition, Summary, Description_Text): assess replacing with
      Breakdance fundamental `f-*` text elements; keep registered while any site uses them.
