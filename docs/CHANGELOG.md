# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## Table of contents

- [[Unreleased]](#unreleased)
- [[0.1.0] - 2026-12-17](#010---2026-12-17)

## [Unreleased]

## [0.1.0] - 2026-12-17

### Added

- `data/catalog.json` 0.1.0 (reviewed 2026-12-17): 22 entries from 10 operators. AI training crawlers, AI search
  crawlers, user-initiated fetchers, hosted browser agents (Web Bot Auth signature agent, SAIL list), an open web
  archive crawler, robots.txt control tokens and search engine crawlers as allowlist candidates. Every
  `prefixes_json` ranges URL was reachable on 2026-12-17; `anthropic.agent` uses a SAIL document (`sail_toml`, not
  consumed by AiGuardBundle 0.1), and the entries from secondary sources are marked `to_confirm`.
- `schema/catalog.schema.json` (JSON Schema draft 2020-12, `schema_version` 1).
- `Nowo\AiCrawlerCatalog\AiCrawlerCatalog`: `dataPath()`, `schemaPath()`, `load()` with a schema version check, and
  `CatalogUnreadableException`.
- Consistency tests on top of the schema (one operator per User-Agent token, methods backed by their sources,
  secondary sources marked `to_confirm`).

### Catalog

- Marked `to_confirm`: the robots.txt behaviour of `openai.adsbot`; the legacy `anthropic.legacy` token; the vendor
  pages of `microsoft.bingbot`, `apple.applebot`, `duckduckgo.duckduckbot`; the secondary-source entries
  `apple.extended`, `meta.external_agent`, `meta.external_fetcher`, `bytedance.bytespider`.
