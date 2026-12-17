# PHP-FIG PSR evaluation (REQ-CS-007)

Package: `nowo-tech/ai-crawler-catalog` (`library`)

This document records which [PHP-FIG PSRs](https://www.php-fig.org/psr/) apply to this package.
Only contracts that add clear interoperability or maintainability value are **Adopted**.
Others are **N/A**.

## Table of contents

- [Baseline (always)](#baseline-always)
- [Interface / contract PSRs](#interface--contract-psrs)
- [Summary](#summary)

## Baseline (always)

| PSR | Decision | How |
| --- | -------- | --- |
| PSR-12 (coding style) | **Adopted** | `@PER-CS` (which extends PSR-12) in `.php-cs-fixer.dist.php` (REQ-CS-001, REQ-CS-009). |
| PSR-4 (autoloading) | **Adopted** | `composer.json` `autoload` / `autoload-dev` PSR-4 maps. |

## Interface / contract PSRs

| PSR | Decision | Notes |
| --- | -------- | ----- |
| PSR-3 Logger | N/A | The package does not log. |
| PSR-6 / PSR-16 Cache | N/A | No cache; consumers compile the data themselves. |
| PSR-7 / PSR-17 / PSR-18 HTTP | N/A | The package never fetches anything. |
| PSR-11 Container | N/A | No services. |
| PSR-14 Event dispatcher | N/A | No events. |
| PSR-20 Clock | N/A | No time-dependent code. |

## Summary

PSR-12 (through PER-CS) and PSR-4 only: the package is data plus a stateless locator.
