# Contributing

Thanks for helping. This package is data first: every entry must be traceable to a public source.

## Table of contents

- [Code of Conduct](#code-of-conduct)
- [What belongs here](#what-belongs-here)
- [Getting started](#getting-started)
- [Quality gates](#quality-gates)
- [Backward compatibility](#backward-compatibility)
- [Commits and pull requests](#commits-and-pull-requests)
- [Git hooks (REQ-GIT-001)](#git-hooks-req-git-001)
- [Cursor Agent](#cursor-agent)

## Code of Conduct

This project follows the [Contributor Covenant Code of Conduct](../CODE_OF_CONDUCT.md). By participating, you are expected to uphold it. Please report unacceptable behavior to **hectorfranco@nowo.tech**.

## What belongs here

- `data/catalog.json`: the entries. Facts only, each with the vendor page it comes from.
- `schema/catalog.schema.json`: the format (JSON Schema draft 2020-12).
- `src/`: a stateless locator (`AiCrawlerCatalog`). No detection or policy code: consumers compile the data.

## Proposing or changing an entry

1. Read the vendor's own page. Put its URL in `source.url` with `quality: vendor`. A third-party list is allowed only as
   `quality: secondary`, and then `to_confirm` must contain `source`.
2. Record what the vendor says, not what you expect: purpose, robots.txt behaviour, ranges file, DNS suffixes. Any field
   you could not confirm goes into `to_confirm`.
3. Set `reviewed_at` to the day you read the page.
4. Run `make test` (schema plus consistency rules: one operator per User-Agent token, methods match their sources).
5. Add a `### Catalog` line to the changelog. A data change is a patch release; a new field or format is a minor or a
   major release (see [UPGRADING.md](UPGRADING.md)).

## Getting started

```bash
make setup-hooks
make up
make test
make release-check
```

Without Docker: `composer install` then `composer qa`.

## Quality gates

- `composer cs-check` / `composer cs-fix`: PHP-CS-Fixer.
- `composer phpstan`: level max, FrankenPHP worker rulesets, empty `ignoreErrors`.
- `composer test`: PHPUnit, including the schema and consistency checks of `data/catalog.json`; coverage of `src/` must
  stay at 100% of lines and methods (CI enforces it).
- `composer rector-dry`: no pending changes.
- `composer igor`: worker-state audit exits 0.
- `composer validate --strict`.

## Backward compatibility

Consumers compile the data at build or sync time, so the format is the public contract:

- Adding an entry, an operator, a token or a ranges URL is a **patch** (data) change.
- Adding an optional field, a purpose or a range format consumers may ignore is a **minor** change.
- Removing or renaming a field, changing a field's meaning or raising `schema_version` is a **major** change.
- Renaming an entry id is a major change (hosts reference ids in their policies); retire an id instead.

## Commits and pull requests

- Conventional commit subjects (`feat:`, `fix:`, `docs:`, `refactor:`, `test:`, `chore:`).
- No AI co-author trailers of any kind (REQ-GIT-001).
- One topic per pull request, with the changelog entry in the same pull request.
- `main` is protected: pull request plus green CI, no force-push, no deletion (REQ-GIT-002).

## Git hooks (REQ-GIT-001)

Do **not** add `Co-authored-by: Cursor` or `cursoragent@cursor.com` trailers, nor `Co-Authored-By: Claude …` / `noreply@anthropic.com` ones, to commit messages.

```bash
make setup-hooks
make check-no-cursor-coauthor
```

`make setup-hooks` installs `.githooks/commit-msg`. Run it once per clone before your first commit. Maintainers run
`make check-no-cursor-coauthor` again **after** the release commit and **before** `git push`. If CI fails because
trailers already reached the remote, see [GITHUB_CI.md](GITHUB_CI.md) and run `make strip-cursor-coauthor-from-history`
before `git push --force-with-lease` (maintainer decision).

## Cursor Agent

Contributors using Cursor Agent on this repository should enable these user-level settings (REQ-IDE-006):

1. **Submit with Ctrl + Enter** (macOS: **⌘ + Enter**) — Cursor Settings → Agents / Chat. Enter inserts a newline; Ctrl/⌘+Enter submits.
2. **Queue follow-ups** in user `settings.json`:

```json
{
  "cursor.composer.queueMessageDefaultBehavior": "queue"
}
```

Do not use `"steer"` as the default: it interrupts a running agent turn.
