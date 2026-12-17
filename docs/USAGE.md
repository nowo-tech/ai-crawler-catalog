# Usage

## Table of contents

- [Load the catalog](#load-the-catalog)
- [Classify a request (consumer side)](#classify-a-request-consumer-side)
- [Generate robots.txt groups (consumer side)](#generate-robotstxt-groups-consumer-side)
- [Errors](#errors)

## Load the catalog

```php
use Nowo\AiCrawlerCatalog\AiCrawlerCatalog;

$catalog = AiCrawlerCatalog::load();

$byToken = [];
foreach ($catalog['entries'] as $entry) {
    foreach ($entry['ua_tokens'] as $token) {
        $byToken[strtolower($token)] = $entry['id'];
    }
}
```

The class is stateless: it returns a fresh array on every call. Consumers that run in long-lived workers compile it
once (at container build or catalog sync) into their own immutable structure.

## Classify a request (consumer side)

The catalog does not classify; it gives a consumer what it needs to:

1. Match the User-Agent against `ua_tokens` (case-insensitive, on word boundaries). A match is a **claim**.
2. If the entry has `ip_ranges`, check the client IP against the ranges fetched from `verification.ranges`. Inside:
   verified. Outside: the request claims a vendor name from a network the vendor does not use (spoofed).
3. If the entry has no ranges and no other method (`ua_token` only), the claim cannot be verified; it is still a
   self-declaration.
4. `reverse_dns` and `web_bot_auth` need network lookups or key directories; do them off the request path.

## Generate robots.txt groups (consumer side)

Use `robots_tokens` (including control tokens such as `Google-Extended`, which have no traffic and can only be
addressed in robots.txt). Group by `purpose` to offer "block training, allow search" choices.

## Errors

`AiCrawlerCatalog::load()` throws `Nowo\AiCrawlerCatalog\Exception\CatalogUnreadableException` when the file is
missing, is not JSON, or has a `schema_version` other than 1. The message names the path, never file content.
