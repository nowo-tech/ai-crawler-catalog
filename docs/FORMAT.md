# Format and sources

## Table of contents

- [Files](#files)
- [Top level](#top-level)
- [Operators](#operators)
- [Entries](#entries)
- [Range formats](#range-formats)
- [Consistency rules](#consistency-rules)
- [Entries in 0.1.0](#entries-in-010)

## Files

| File | Content |
|---|---|
| `data/catalog.json` | The catalog |
| `schema/catalog.schema.json` | JSON Schema (draft 2020-12) of the catalog, `schema_version` 1 |

## Top level

| Key | Type | Meaning |
|---|---|---|
| `schema_version` | int | Format version (1). Raised only by a major release |
| `catalog_version` | string | Data version, equal to the package version that last changed the data |
| `reviewed_at` | date | Day of the last full review of the entries |
| `range_formats` | object | Description of every range format an entry may reference |
| `operators` | list | The companies or projects that run the crawlers |
| `entries` | list | One per crawler, fetcher, agent or control token |

## Operators

`id` (`^[a-z][a-z0-9_]*$`), `name`, `group` (`ai`, `search_engine`, `archive`), `website`. The group lets a policy
allow "verified search engines" without listing each crawler.

## Entries

| Key | Type | Meaning |
|---|---|---|
| `id` | string | `operator.product`, stable; hosts reference it in policies |
| `operator` | string | An operator id |
| `product` | string | The vendor's name for it |
| `purpose` | enum | `training`, `search`, `user_fetch`, `agent`, `assistant_api`, `archive`, `ads`, `unknown` |
| `ua_tokens` | list | Tokens matched in the User-Agent (case-insensitive, on word boundaries). Empty for control tokens and signature-only agents |
| `robots_tokens` | list | robots.txt `User-agent` groups that control it |
| `control_token` | bool | robots.txt token without traffic of its own: cannot be seen at request time |
| `honours_robots` | enum | What the vendor states: `yes`, `no`, `user_initiated` (fetches a user asked for; robots.txt may not apply), `unknown`, `not_applicable` |
| `verification.methods` | list | `ua_token` (claim only), `ip_ranges`, `reverse_dns`, `web_bot_auth`, `sail` |
| `verification.ranges` | list | `{url, format}` of the vendor's IP-range files |
| `verification.dns_suffixes` | list | Forward-confirmed reverse DNS suffixes the vendor documents |
| `verification.signature_agent` | string or null | Web Bot Auth `Signature-Agent` origin whose key directory signs the requests |
| `source` | object | `url` of the page the entry comes from and its `quality` (`vendor` or `secondary`) |
| `reviewed_at` | date | Day the source was read |
| `to_confirm` | list | Fields not yet confirmed against a vendor page |
| `notes` | string | Short plain-text remarks |

## Range formats

- `prefixes_json`: `{"creationTime": "...", "prefixes": [{"ipv4Prefix": "192.0.2.0/24"}, {"ipv6Prefix": "2001:db8::/32"}]}`.
  Every ranges file listed in 0.1.0 uses it except the SAIL document of `anthropic.agent` (checked on 2026-12-17).
- `sail_toml`: a SAIL document (`draft-kelley-webbotauth-sail-00`, an individual Internet-Draft): TOML with
  `prefix_sets` holding `ipv4_prefixes` / `ipv6_prefixes`. Consumers may ignore it until the draft settles.

Several entries may share one source (for example the three Anthropic crawlers publish one list): verification
then proves the operator, not the product.

Consumers should fetch these files on a schedule (never on a request path), refuse implausible changes, and keep the
previous copy on failure. `creationTime` is the vendor's own stamp and can be old for lists that rarely change.

## Consistency rules

Enforced by `tests/Unit/CatalogDataTest.php` on top of the schema:

- Entry and operator ids are unique; every entry's operator exists and prefixes its id.
- A User-Agent token belongs to one entry only (case-insensitive).
- `ip_ranges` ⇔ a `prefixes_json` source; `sail` ⇔ a `sail_toml` source; `reverse_dns` ⇔ DNS suffixes;
  `web_bot_auth` ⇔ a signature agent; `ua_token` is the only method of a User-Agent-only entry.
- A control token has no User-Agent token and no method, but at least one robots.txt token.
- A `secondary` source is always listed in `to_confirm`.

## Entries in 0.1.0

| Entry | User-Agent tokens | Purpose | Robots | Verification | Source | To confirm |
|---|---|---|---|---|---|---|
| `openai.gptbot` | `GPTBot` | training | yes | `prefixes_json` https://openai.com/gptbot.json | [vendor](https://developers.openai.com/api/docs/bots) | — |
| `openai.searchbot` | `OAI-SearchBot` | search | yes | `prefixes_json` https://openai.com/searchbot.json | [vendor](https://developers.openai.com/api/docs/bots) | — |
| `openai.chatgpt_user` | `ChatGPT-User` | user_fetch | user_initiated | `prefixes_json` https://openai.com/chatgpt-user.json | [vendor](https://developers.openai.com/api/docs/bots) | — |
| `openai.adsbot` | `OAI-AdsBot` | ads | unknown | `prefixes_json` https://openai.com/adsbot.json | [vendor](https://developers.openai.com/api/docs/bots) | honours_robots |
| `openai.agent` | — | agent | not_applicable | signature agent https://chatgpt.com | [vendor](https://help.openai.com/en/articles/11845367) | — |
| `anthropic.claudebot` | `ClaudeBot` | training | yes | `prefixes_json` https://claude.com/crawling/bots.json | [vendor](https://support.claude.com/en/articles/8896518) | — |
| `anthropic.claude_user` | `Claude-User` | user_fetch | yes | `prefixes_json` https://claude.com/crawling/bots.json | [vendor](https://support.claude.com/en/articles/8896518) | — |
| `anthropic.claude_searchbot` | `Claude-SearchBot` | search | yes | `prefixes_json` https://claude.com/crawling/bots.json | [vendor](https://support.claude.com/en/articles/8896518) | — |
| `anthropic.agent` | `Claude-Agent` | agent | not_applicable | `sail_toml` https://claude.com/.well-known/sail | [vendor](https://support.claude.com/en/articles/18234133) | — |
| `anthropic.legacy` | `anthropic-ai` | training | unknown | none (User-Agent claim only) | [vendor](https://support.claude.com/en/articles/8896518) | honours_robots, ua_tokens |
| `perplexity.bot` | `PerplexityBot` | search | yes | `prefixes_json` https://www.perplexity.ai/perplexitybot.json | [vendor](https://docs.perplexity.ai/guides/bots) | — |
| `perplexity.user` | `Perplexity-User` | user_fetch | no | `prefixes_json` https://www.perplexity.ai/perplexity-user.json | [vendor](https://docs.perplexity.ai/guides/bots) | — |
| `commoncrawl.ccbot` | `CCBot` | archive | yes | `prefixes_json` https://index.commoncrawl.org/ccbot.json<br>DNS `crawl.commoncrawl.org` | [vendor](https://commoncrawl.org/ccbot) | — |
| `google.extended` | — | training | yes | none (control token) | [vendor](https://developers.google.com/crawling/docs/crawlers-fetchers/google-common-crawlers) | — |
| `google.googlebot` | `Googlebot` | search | yes | `prefixes_json` https://developers.google.com/static/crawling/ipranges/common-crawlers.json<br>DNS `googlebot.com`, `google.com` | [vendor](https://developers.google.com/search/docs/crawling-indexing/verifying-googlebot) | — |
| `microsoft.bingbot` | `bingbot` | search | yes | `prefixes_json` https://www.bing.com/toolbox/bingbot.json<br>DNS `search.msn.com` | [vendor](https://www.bing.com/webmasters/help/which-crawlers-does-bing-use-8c184ec0) | source, dns_suffixes |
| `apple.applebot` | `Applebot` | search | yes | `prefixes_json` https://search.developer.apple.com/applebot.json<br>DNS `applebot.apple.com` | [vendor](https://support.apple.com/en-us/119829) | source, dns_suffixes |
| `apple.extended` | — | training | yes | none (control token) | [secondary](https://darkvisitors.com/agents) | source, control_token |
| `duckduckgo.duckduckbot` | `DuckDuckBot` | search | yes | `prefixes_json` https://duckduckgo.com/duckduckbot.json | [vendor](https://duckduckgo.com/duckduckgo-help-pages/results/duckduckbot) | source |
| `meta.external_agent` | `meta-externalagent` | training | unknown | none (User-Agent claim only) | [secondary](https://darkvisitors.com/agents) | source, honours_robots, verification |
| `meta.external_fetcher` | `meta-externalfetcher` | user_fetch | unknown | none (User-Agent claim only) | [secondary](https://darkvisitors.com/agents) | source, honours_robots, verification |
| `bytedance.bytespider` | `Bytespider` | training | unknown | none (User-Agent claim only) | [secondary](https://darkvisitors.com/agents) | source, honours_robots |
