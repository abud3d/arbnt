# ArabNT delivery roadmap

This roadmap tracks the SEO and content expansion on the `arabnt` branch.

## Phase 1 — crawl foundation

- Shared crawl policy in `robots.txt`.
- Initial XML sitemap in `sitemap.xml`.
- Keep private, admin, installer, and API routes out of indexing.
- Preserve the existing ARBNT visual system and current community routes.

Acceptance: the files are valid UTF-8 text, point to `arbnt.com`, and are present on the `arabnt` branch.

## Phase 2 — shared page shell

- Move header and footer navigation into one server-rendered PHP partial.
- Use the partial from public pages so one edit updates every page.
- Add a single navigation configuration for Arabic and English labels.

## Phase 3 — content model

- Add sections, articles, tags, translations, and related-content relations to the JSON model.
- Keep drafts out of public output.
- Add stable slugs and canonical URLs.

## Phase 4 — rendered SEO pages

- Render section and article HTML on the server.
- Generate unique title, description, canonical, Open Graph, Schema.org, breadcrumbs, and language alternates per URL.
- Generate the sitemap from published content rather than a hand-maintained list.

## Phase 5 — editorial administration

- Add section and article management to the existing admin area.
- Add translation pairing, related-content selection, preview, and publish state.
- Update header and footer menus from the admin configuration.

## Phase 6 — verification

- Validate PHP and JavaScript syntax.
- Validate internal links, XML, metadata, and noindex rules.
- Run GitHub Actions on every phase before merging or deploying.

No phase is considered complete until its acceptance checks pass on the branch.
