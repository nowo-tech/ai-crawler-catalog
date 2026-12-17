# AI Crawler Catalog Constitution

## Core Principles

### I. Documented data contract
The format lives in `schema/catalog.schema.json`, `docs/FORMAT.md` and `specs/001-baseline/spec.md`. The schema is the normative contract for consumers.

### II. Facts with sources
Every entry names the public page it comes from and the day it was read. What could not be confirmed is listed in `to_confirm`; nothing is guessed.

### III. Spec-first, test-proven
PHPUnit validates the data against the schema and the consistency rules; PHPStan checks the locator. Every production file under `src/`, `data/` and `schema/` appears in `specs/001-baseline/code-inventory.md`.

### IV. Data only
No detection, policy, network or framework code in this package; consumers compile the data.

## Governance
Amendments update this file, the baseline spec when principles affect behavior, and `docs/CHANGELOG.md` when consumer-visible.

**Version**: 1.0.0 | **Ratified**: 2026-12-17 | **Last Amended**: 2026-12-17
