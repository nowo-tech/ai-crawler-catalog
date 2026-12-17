# Security

## Table of contents

- [Scope](#scope)
- [Attack surface](#attack-surface)
- [Threat model](#threat-model)
- [Mitigations](#mitigations)
- [What consumers must still do](#what-consumers-must-still-do)
- [Secrets and cryptography](#secrets-and-cryptography)
- [Logging](#logging)
- [Dependencies and updates](#dependencies-and-updates)
- [Permissions and exposure](#permissions-and-exposure)
- [Reporting](#reporting)
- [Release security checklist (12.4.1)](#release-security-checklist-1241)
- [AI security audit](#ai-security-audit)

## Scope

The package ships data (`data/catalog.json`), its JSON Schema and a stateless locator class. It does not fetch
anything, classify requests or enforce a policy. Consumers that do are responsible for their own request path.

## Attack surface

- The JSON files themselves, reviewed in pull requests like code.
- `AiCrawlerCatalog::load(?string $path)`: reads a file path given by the consumer (default: the bundled file).

## Threat model

| Threat | Risk |
| --- | --- |
| **Poisoned data**: a pull request adds a broad IP range or a ranges URL on an attacker's host, so consumers treat an attacker's traffic as a verified crawler | High for consumers that allow verified crawlers |
| **Wrong attribution**: a token mapped to the wrong operator or purpose blocks a wanted crawler or allows an unwanted one | Medium |
| **Stale data**: a vendor moves its ranges; the old URL keeps serving an outdated list | Medium |
| **Oversized or malicious JSON** passed to `load()` from an untrusted path | Low (consumer chooses the path) |
| **SSRF through ranges URLs** when a consumer fetches them | Medium (consumer side) |

## Mitigations

- The catalog holds **URLs of vendor ranges, never ranges**: a reviewer checks one URL per entry, on the vendor's own
  domain, `https://` only (schema pattern).
- Every entry names its source and `reviewed_at`; unconfirmed fields are listed in `to_confirm`; secondary sources are
  forced into `to_confirm` by a test.
- One operator per User-Agent token (test), so a token cannot be silently re-attributed.
- `load()` decodes with a depth limit of 64 and `JSON_THROW_ON_ERROR`, checks the schema version, and puts only the
  path in its exception messages.
- Changes to `data/` need a pull request with green CI (branch protection, REQ-GIT-002).

## What consumers must still do

- Fetch the ranges URLs off the request path, through an SSRF guard, with a host allowlist, no redirects, a size cap
  and a timeout.
- Refuse implausible lists (large shrink or growth, prefixes broader than /8 for IPv4 or /16 for IPv6) and keep the
  previous copy.
- Treat a User-Agent token as a claim; only a range, DNS or signature check verifies it.
- Validate any catalog copy that does not come from this package against `schema/catalog.schema.json`.

## Secrets and cryptography

None. The package holds no secrets and uses no cryptography.

## Logging

The package does not log.

## Dependencies and updates

No runtime dependency besides `ext-json`. Development tools are kept current by Dependabot; `composer audit` runs in
CI.

## Permissions and exposure

No endpoints, no commands, no services.

## Reporting

Report vulnerabilities to **hectorfranco@nowo.tech**. Do not open a public issue for an unfixed vulnerability. See also
[.github/SECURITY.md](../.github/SECURITY.md).

## Release security checklist (12.4.1)

| Item | Status |
| --- | --- |
| `docs/SECURITY.md` and `.github/SECURITY.md` exist and stay in English | Required |
| No secrets in the tree | Required |
| Every ranges URL is `https://` on the vendor's domain; new URLs reviewed by hand | Required |
| `composer audit` reviewed in CI | Required |
| No public endpoints | N/A |
| FrankenPHP worker (`reset_kernel: false`) | N/A: stateless class, no service |
| AI security audit (REQ-SEC-004) | Pending before 0.1.0 |

## AI security audit

Not audited yet. The data file is the main review target (see the threat model).
