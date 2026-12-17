# Configuration

## Table of contents

- [No configuration](#no-configuration)
- [Choosing the data file](#choosing-the-data-file)
- [Refreshing vendor ranges](#refreshing-vendor-ranges)

## No configuration

This package has no configuration, no services and no environment variables. It has no env-style setting, so
REQ-RUNTIME-004 does not apply.

## Choosing the data file

`AiCrawlerCatalog::load()` reads the bundled `data/catalog.json`. Pass a path to read another copy (for example a file
a consumer imported for an air-gapped host): `AiCrawlerCatalog::load('/srv/catalog/catalog.json')`. The schema version
is checked; validate other copies against `AiCrawlerCatalog::schemaPath()` before trusting them. `load()` is meant for
trusted files: it reads the whole file without a size cap, so never pass a path an untrusted party controls (check
its size first if you must).

## Refreshing vendor ranges

The catalog lists **where** each vendor publishes its IP ranges, not the ranges themselves. How often they are fetched,
through which outbound guard, and which hosts are allowed are the consumer's settings.
