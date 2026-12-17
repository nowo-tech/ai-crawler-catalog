# Code inventory — 001-baseline

**Last audited:** 2026-12-17  
**Package:** `nowo-tech/ai-crawler-catalog`  
**Production units:** 4 (every file tracked under `src/`, `data/` and `schema/`)  
**Mapped:** 4  
**Unmapped:** 0

Audit: `git ls-files src data schema | wc -l` must equal the mapped count below.

## Data

| Source path | Requirement IDs |
| --- | --- |
| `data/catalog.json` | FR-DATA-001..005, FR-CONS-001..004 |
| `schema/catalog.schema.json` | FR-DATA-001..005 |

## Locator

| Source path | Requirement IDs |
| --- | --- |
| `src/AiCrawlerCatalog.php` | FR-LOAD-001, FR-LOAD-002, FR-LOAD-003 |
| `src/Exception/CatalogUnreadableException.php` | FR-LOAD-003 |
