# AI Crawler Catalog

[![CI](https://github.com/nowo-tech/ai-crawler-catalog/actions/workflows/ci.yml/badge.svg)](https://github.com/nowo-tech/ai-crawler-catalog/actions/workflows/ci.yml) [![Packagist Version](https://img.shields.io/packagist/v/nowo-tech/ai-crawler-catalog.svg?style=flat)](https://packagist.org/packages/nowo-tech/ai-crawler-catalog) [![Packagist Downloads](https://img.shields.io/packagist/dt/nowo-tech/ai-crawler-catalog.svg)](https://packagist.org/packages/nowo-tech/ai-crawler-catalog) [![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE) [![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php)](https://php.net) [![GitHub stars](https://img.shields.io/github/stars/nowo-tech/ai-crawler-catalog.svg?style=social&label=Star)](https://github.com/nowo-tech/ai-crawler-catalog) [![Coverage](https://img.shields.io/badge/Coverage-100%25-brightgreen)](#tests-and-coverage)

> ⭐ **Found this useful?** Install it from [Packagist](https://packagist.org/packages/nowo-tech/ai-crawler-catalog) and star [ai-crawler-catalog](https://github.com/nowo-tech/ai-crawler-catalog).

A **data-only** catalog of AI crawlers, AI agents and search engine crawlers: which User-Agent tokens they send, which
robots.txt tokens control them, what they crawl for, where the vendor publishes their IP ranges, and how a request
claiming to be one of them can be verified. Every entry names the vendor page it comes from; entries or fields not yet
confirmed against a vendor page are marked `to_confirm`.

One catalog feeds both sides of the same policy: the robots.txt rules a site publishes and the request-time checks that
enforce them. The package has no runtime dependency, no framework code and no network access.

> Data, not a guarantee. Vendors add, rename and retire crawlers; the ranges files are fetched by consumers on their own
> schedule. A User-Agent token alone is a claim: verification needs the vendor's published ranges (or DNS, or a
> signature) as listed for each entry.

## Table of contents

- [Features](#features)
- [Installation](#installation)
- [Quick start](#quick-start)
- [Requirements](#requirements)
- [Configuration](#configuration)
- [What is in the catalog](#what-is-in-the-catalog)
- [Documentation](#documentation)
- [Tests and coverage](#tests-and-coverage)
- [License](#license)

## Features

- **Entries per crawler or agent**: id (`operator.product`), operator, product, purpose (`training`, `search`,
  `user_fetch`, `agent`, `assistant_api`, `archive`, `ads`, `unknown`), User-Agent tokens, robots.txt tokens.
- **Verification methods**: vendor IP-range files (`prefixes_json`, `sail_toml`), reverse DNS suffixes, Web Bot Auth
  signature agent, or a User-Agent token only.
- **Control tokens**: robots.txt-only tokens with no traffic of their own (for example `Google-Extended`) are flagged
  `control_token: true`, so consumers do not try to detect them at request time.
- **Robots behaviour as stated by the vendor**: `yes`, `no`, `user_initiated`, `unknown`, `not_applicable`.
- **Provenance**: `source.url`, `source.quality` (`vendor` or `secondary`), `reviewed_at`, and a `to_confirm` list.
- **JSON Schema** (draft 2020-12) plus consistency tests in CI: one operator per User-Agent token, every method backed
  by its source.

## Installation

```bash
composer require nowo-tech/ai-crawler-catalog
```

See [Installation](docs/INSTALLATION.md).

## Quick start

```php
use Nowo\AiCrawlerCatalog\AiCrawlerCatalog;

$catalog = AiCrawlerCatalog::load();          // array decoded from data/catalog.json, schema version checked

foreach ($catalog['entries'] as $entry) {
    // $entry['id'], $entry['ua_tokens'], $entry['verification']['ranges'], ...
}

$schema = AiCrawlerCatalog::schemaPath();     // validate files from elsewhere against it
```

Non-PHP consumers read `vendor/nowo-tech/ai-crawler-catalog/data/catalog.json` directly.

## Requirements

- PHP >= 8.2 (only for the locator class; the data itself is plain JSON)
- `ext-json`

## Configuration

None. The package ships files; consumers decide how often they refresh the vendor ranges it points to. See
[Configuration](docs/CONFIGURATION.md).

## What is in the catalog

Catalog 0.1.0 (reviewed 2026-12-17) lists 22 entries from 10 operators: training crawlers, AI search crawlers,
user-initiated fetchers, hosted browser agents, an open web archive, robots.txt control tokens and the major search
engine crawlers (as allowlist candidates). The full list with sources is in [Format and sources](docs/FORMAT.md).

## Documentation

- [Installation](docs/INSTALLATION.md)
- [Configuration](docs/CONFIGURATION.md)
- [Usage](docs/USAGE.md)
- [Contributing](docs/CONTRIBUTING.md)
- [Code of Conduct](CODE_OF_CONDUCT.md)
- [Changelog](docs/CHANGELOG.md)
- [Upgrading](docs/UPGRADING.md)
- [Release](docs/RELEASE.md)
- [Security](docs/SECURITY.md)
- [Engram](docs/ENGRAM.md)
- [Spec-driven development](docs/SPEC-DRIVEN-DEVELOPMENT.md)
- [GitHub Spec Kit](docs/SPEC-KIT.md)

### Additional documentation

- [Format and sources](docs/FORMAT.md)
- [GitHub Actions CI requirements](docs/GITHUB_CI.md)
- [PSR evaluation (REQ-CS-007)](docs/PSR.md)

## Tests and coverage

- Tests: PHPUnit under `tests/Unit/` (locator, error paths, JSON Schema validation of the shipped data, consistency
  rules per entry)
- Coverage:
  - PHP: 100%
  - TS/JS: N/A
  - Python: N/A
- Badge / CI: PHPUnit coverage job on PHP 8.2

## License

MIT. See [LICENSE](LICENSE).
