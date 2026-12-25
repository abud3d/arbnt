# Phase 2 — shared content foundation

The arabnt branch now has bilingual JSON collections for sections and articles.

- content/sections.json stores published section metadata in Arabic and English.
- content/articles.json stores published article metadata, section ownership, and related section slugs.
- app/content.php provides validated collection, published-item, slug, and locale helpers.
- app/seo.php centralizes title, description, canonical, robots, Open Graph, and JSON-LD preparation.

The next phase will render these collections through public section and article routes and connect them to the shared navigation.
