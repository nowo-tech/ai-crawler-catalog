# Baseline specification — AI Crawler Catalog

**Package:** `nowo-tech/ai-crawler-catalog`  
**Status:** Implemented (unreleased, 0.1.0 candidate)  
**Last updated:** 2026-12-17  
**Origin:** owner decision Q-AG-3 (2026-12-17): one AI crawler catalog shared by the robots.txt side and the request
policy side, as a data-only package

## Product summary

A reviewed, versioned list of AI crawlers, AI agents and search engine crawlers: the User-Agent and robots.txt tokens
they use, their purpose, how the vendor says they treat robots.txt, and where the vendor publishes the IP ranges (or
DNS names, or signing keys) that verify them. Consumers compile it; the package itself does nothing at runtime.

## User scenarios

### US-01 — Attribute a User-Agent

- **Given** a request whose User-Agent contains `GPTBot/1.2`
- **When** a consumer matches it against `ua_tokens`
- **Then** it finds exactly one entry (`openai.gptbot`, purpose `training`) (FR-DATA-002, FR-CONS-002)

### US-02 — Verify a claim

- **Given** the entry `openai.gptbot`
- **When** a consumer needs to verify the claim
- **Then** it finds `verification.ranges[0]` = `https://openai.com/gptbot.json` in format `prefixes_json` (FR-DATA-003)

### US-03 — robots.txt groups

- **Given** a site that blocks training but allows search
- **When** a generator groups entries by purpose
- **Then** it gets `robots_tokens` for both, including control tokens such as `Google-Extended` (FR-DATA-004)

### US-04 — Trust the data

- **Given** any entry
- **When** a reviewer reads it
- **Then** it names a source URL and quality, the day it was read, and what is still to confirm (FR-DATA-005, FR-CONS-004)

### US-05 — PHP without a framework

- **Given** a plain PHP project
- **When** it calls `AiCrawlerCatalog::load()`
- **Then** it gets the decoded array, or `CatalogUnreadableException` for a missing, invalid or other-version file (FR-LOAD-001..003)

## Functional requirements

- **FR-DATA-001**: `data/catalog.json` validates against `schema/catalog.schema.json` (draft 2020-12, no unknown keys).
- **FR-DATA-002**: each entry has a stable id `operator.product`, an operator, a product, a purpose from the closed list.
- **FR-DATA-003**: verification is described by methods (`ua_token`, `ip_ranges`, `reverse_dns`, `web_bot_auth`, `sail`) and their sources (https URLs with a declared format, DNS suffixes, signature agent). The catalog never holds IP ranges itself.
- **FR-DATA-004**: robots.txt-only tokens are `control_token: true` with no User-Agent token.
- **FR-DATA-005**: every entry has `source.url`, `source.quality`, `reviewed_at`, `to_confirm`.
- **FR-CONS-001**: entry and operator ids are unique; each entry's operator exists and prefixes its id.
- **FR-CONS-002**: a User-Agent token (case-insensitive) belongs to one entry only.
- **FR-CONS-003**: each method is backed by its source and the other way round.
- **FR-CONS-004**: a secondary source is always listed in `to_confirm`.
- **FR-LOAD-001**: `dataPath()` and `schemaPath()` return the absolute paths of the shipped files.
- **FR-LOAD-002**: `load(?string $path)` decodes a catalog (default: the shipped one), depth limit 64.
- **FR-LOAD-003**: `load()` throws `CatalogUnreadableException` for a missing file, invalid JSON (cause kept) or a `schema_version` other than 1; messages hold the path, never content.

## Success criteria

- **SC-001**: CI validates the data on every pull request (schema + consistency).
- **SC-002**: 100% statement and method coverage of `src/`.
- **SC-003**: every ranges URL in the catalog answered HTTP 200 in `prefixes_json` format on the review day (or is marked `to_confirm`).

## Key entities

- **Operator**: company or project (`group`: `ai`, `search_engine`, `archive`).
- **Entry**: one crawler, fetcher, agent or control token.
- **Range source**: URL + format of a vendor ranges file.

## Assumptions

- Vendors keep their ranges at the listed URLs; consumers refresh them on their own schedule.
- A User-Agent token is a claim; verification is the consumer's job.

## Validation

`make test` (PHPUnit: locator + data), `make phpstan`, `make cs-check`, `make rector-dry`, `make igor`,
`make release-check`.

## Scope

### In scope

Data, schema, locator, tests, docs.

### Explicit non-goals

Fetching, classification, policy enforcement, robots.txt serving.
