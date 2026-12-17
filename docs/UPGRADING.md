# Upgrading

## Table of contents

- [Versioning of the data](#versioning-of-the-data)
- [To 0.1.0](#to-010)

## Versioning of the data

- Patch: entries, tokens, URLs or notes added or corrected (data only).
- Minor: an optional field, purpose or range format that consumers may ignore.
- Major: a field removed, renamed or with a new meaning; an entry id renamed; `schema_version` raised.

Consumers should accept unknown entries and ignore range formats they do not support.

## To 0.1.0

First release; nothing to upgrade from.
