# Copilot / coding agent instructions — AI Crawler Catalog

## Product

- `nowo-tech/ai-crawler-catalog`: a data-only catalog of AI crawlers, AI agents and search engine crawlers
  (`data/catalog.json`), its JSON Schema (`schema/catalog.schema.json`) and a stateless locator
  (`src/AiCrawlerCatalog.php`).
- Every entry needs a public source; unconfirmed fields go into `to_confirm`. Never add IP ranges, only vendor URLs.

## Conventions

- Keep PHPDoc, comments, and Markdown in **English**.
- Data changes: follow docs/CONTRIBUTING.md (vendor source, reviewed_at, changelog `### Catalog`).
- Document config/API changes in `docs/` and `docs/CHANGELOG.md`.
- Do **not** add `Co-authored-by: Cursor` or `cursoragent@cursor.com` trailers to commit messages.
- Never add `Co-Authored-By: Claude …` / `noreply@anthropic.com` trailers either (REQ-GIT-001).

## Quality

- Run `make test`, `make phpstan`, `make cs-check` and `make igor` before release.
- Keep PHP line coverage at 100%.
