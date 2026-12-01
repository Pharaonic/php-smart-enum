# Changelog

All notable changes to this project will be documented in this file.

## 8.6.0 - Unreleased

The `8.6.x` line targets PHP 8.6. Behavior is identical to the `8.5.x` line.

### Changed

- **Requires PHP `>=8.6 <8.7`.** Use the `8.5.x` line on PHP 8.5.
- PHPStan analyses against PHP 8.6.
- Development tooling moves to Pest 5 and PHPUnit 13, since Pest 4 cannot install on PHP 8.6.
- The documentation has an upgrade guide, and the README shows installation and a usage example.
- Tests run on Pest and the code style is checked by Pint; CI runs validation, style, static analysis, tests, the security audit and an archive check in order, behind one quality gate.

## 8.5.1 - 2026-10-09

### Changed

- Documentation puts the `is<Case>()` checks first, with a case-name-to-check table (`IN_PROGRESS` → `isInProgress()`), the names that are not checks and what to write instead, and a status-branching example.

## 8.5.0 - 2026-10-09

### Added

- `SmartEnum` trait for native enums.
- Static helpers: `names()`, `labels()`, `values()`, `options()`, `fromName()`, `tryFromName()`, `hasName()`, `hasValue()`.
- Instance helpers: `label()`, `eq()`, `is()`, `isNot()`, `in()`, `notIn()`, `info()`.
- `is<Case>()` checks for every case, resolved by `__call()`; a check shared by two cases throws `BadMethodCallException`.
- Optional global `smart_enum_label()` hook for labels.
- Unit enum support: `values()`, `options()`, `hasValue()`, `info()` and `is()` use the case name as its value.
- Tests, PHPStan (level max), PHP_CodeSniffer (PSR-12) and CI configuration.
- Repository documentation and contribution files.
- Versioned documentation in `docs/` for pharaonic.dev.

### Compatibility

- Requires PHP `>=8.5 <8.6`.
