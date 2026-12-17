# Spec-driven development

## Table of contents

- [Purpose](#purpose)
- [Product layers](#product-layers)
- [User stories](#user-stories)
- [Functional scope](#functional-scope)
- [Public API (Packagist contract)](#public-api-packagist-contract)
- [Validating the functional spec](#validating-the-functional-spec)
- [Requirement identifiers (Makefile)](#requirement-identifiers-makefile)
- [Contributor workflow](#contributor-workflow)
- [Relationship with Engram](#relationship-with-engram)
- [GitHub Spec Kit](#github-spec-kit)
  - [Spec Kit workflow (summary)](#spec-kit-workflow-summary)
- [See also](#see-also)

## Purpose

This document describes **what AI Crawler Catalog guarantees**, how behavior is proven, and how Spec Kit /
Engram fit into the maintainer workflow.

## Product layers

1. **GitHub Spec Kit baseline** — [`specs/001-baseline/`](../specs/001-baseline/) and operator manual [`SPEC-KIT.md`](SPEC-KIT.md).
2. **Integrator contract** — `schema/catalog.schema.json` (normative), [`FORMAT.md`](FORMAT.md) and the locator class.
3. **Repo `REQ-*` traceability** — Makefile and CI. This package has no demos.

Mechanical proof is **PHPUnit** (schema and consistency of the data) + **PHPStan** (+ Igor).

## User stories

| ID | Intent | Scope / docs |
| -- | ------ | ------------ |
| US-01 | Know which User-Agent tokens belong to which AI operator and purpose | `ua_tokens`, `purpose` · [FORMAT](FORMAT.md) |
| US-02 | Verify a claimed crawler against its vendor's published ranges | `verification.ranges` · [USAGE](USAGE.md) |
| US-03 | Write robots.txt groups for training vs search crawlers, including control tokens | `robots_tokens`, `control_token` · [USAGE](USAGE.md) |
| US-04 | Trust the data: every entry traceable to a source, doubts visible | `source`, `reviewed_at`, `to_confirm` · [CONTRIBUTING](CONTRIBUTING.md) |
| US-05 | Read the catalog from PHP without a framework | `AiCrawlerCatalog::load()` · [USAGE](USAGE.md) |

## Functional scope

**Goal:** one reviewed list of AI crawlers and agents that robots.txt generators and request-time policies share.

**In scope:** the data file, its schema, the locator class, the consistency tests.

**Explicit non-goals:** fetching ranges, classifying requests, enforcing policies, serving robots.txt.

**Not part of the Packagist API:** repository tooling (`Makefile`, `.github/`, `.cursor/`, `.specify/`, `specs/`, `tests/`).

## Public API (Packagist contract)

| Artifact | Responsibility |
| --- | --- |
| `data/catalog.json` | The entries (format version `schema_version` 1) |
| `schema/catalog.schema.json` | The format |
| `Nowo\AiCrawlerCatalog\AiCrawlerCatalog` (`dataPath`, `schemaPath`, `load`, `SCHEMA_VERSION`) | Locator |
| `Nowo\AiCrawlerCatalog\Exception\CatalogUnreadableException` | Failure of `load()`; message holds the path only |

## Validating the functional spec

| Command | Proves |
| ------- | ------ |
| `make test` / `make test-coverage` | Locator behaviour (PHP statements = 100%), schema validation and consistency rules of the data |
| `make phpstan` / `make cs-check` / `make rector-dry` / `make igor` | Static quality and worker state |
| `make release-check` | Full pre-release gate, including open-PR and co-author checks |

Behavior changes **require** tests under `tests/`.

## Requirement identifiers (Makefile)

| ID | Location | Meaning |
| -- | -------- | ------- |
| REQ-MAKE-001 | root `Makefile` | `ensure-up`, standard targets, `release-check` |
| REQ-MAKE-002 | root `Makefile` `release-check` | Co-author check, open PRs, style, Rector, PHPStan, Igor, coverage |
| REQ-MAKE-006 | `setup-hooks` | Install `.githooks/commit-msg` |
| REQ-MAKE-008 | `update-deps` | `composer update` in the package container (no demos) |
| REQ-MAKE-009 | `Makefile` | No path outside this git repository |
| REQ-MAKE-010 | `COMPOSE_BIN` | Docker Compose V2 with V1 fallback |
| REQ-GIT-001 | `.githooks/`, `.scripts/check-no-*-coauthor.sh` | No AI co-author trailers |
| REQ-REL-003 | `.scripts/check-open-prs.sh` | No unresolved open pull requests |
| REQ-RUNTIME-002 | — | Not applicable: no service, no state (stateless class); PHPStan worker rulesets and Igor still run |
| REQ-TEST-003 | `.scripts/coverage-check.sh` | Statement coverage gate |

## Contributor workflow

1. Clarify intent against baseline `FR-*` / user stories.
2. Change data or code with tests under `tests/Unit`.
3. Keep `specs/001-baseline/code-inventory.md` at 100% of `src/`, `data/` and `schema/`.
4. Update integrator docs when behavior or config changes.
5. Run `make release-check` before tagging.

## Relationship with Engram

[`ENGRAM.md`](ENGRAM.md) covers Cursor MCP. This file owns **product behavior + local REQ-* traceability**.

## GitHub Spec Kit

Full operator manual: [`SPEC-KIT.md`](SPEC-KIT.md). Baseline: [`specs/001-baseline/spec.md`](../specs/001-baseline/spec.md) + [`code-inventory.md`](../specs/001-baseline/code-inventory.md).

### Spec Kit workflow (summary)

1. Specify / clarify in `specs/`
2. Plan and tasks via Spec Kit skills
3. Implement against `FR-*`
4. Keep inventory at 100% of `src/`
5. Run `make release-check` before tagging

## See also

- [SPEC-KIT.md](SPEC-KIT.md)
- [USAGE.md](USAGE.md)
- [CONFIGURATION.md](CONFIGURATION.md)
- [FORMAT.md](FORMAT.md)
- [CONTRIBUTING.md](CONTRIBUTING.md)
- [RELEASE.md](RELEASE.md)
- [SECURITY.md](SECURITY.md)
