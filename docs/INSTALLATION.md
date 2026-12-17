# Installation

## Table of contents

- [Requirements](#requirements)
- [Install](#install)
- [Non-PHP consumers](#non-php-consumers)

## Requirements

- PHP >= 8.2 with `ext-json`, only for the `AiCrawlerCatalog` locator class.
- No runtime dependency, no framework.

## Install

```bash
composer require nowo-tech/ai-crawler-catalog
```

Nothing to register: the package ships `data/catalog.json`, `schema/catalog.schema.json` and the stateless
`Nowo\AiCrawlerCatalog\AiCrawlerCatalog` locator. Consumers (for example a bot-policy bundle or a robots.txt
generator) require it and compile the data on their side.

## Non-PHP consumers

The data is plain JSON at `vendor/nowo-tech/ai-crawler-catalog/data/catalog.json`. Pin a version and validate the
file against `schema/catalog.schema.json` if you read it from elsewhere.
