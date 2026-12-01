# Maintaining This Package

This file records package-specific maintainer facts that are safe to keep in the public repository.

## Purpose

Smart, lightweight helpers for native PHP enums: one `SmartEnum` trait adds names, values, labels, options, lookup by case name, strict comparisons and `is<Case>()` checks next to PHP's own `cases()`, `from()` and `tryFrom()`. Framework integrations, enum base classes and code generation are out of scope.

## Supported PHP lines

One branch per PHP minor, each requiring exactly that minor (`"php": ">=8.N <8.N+1"`):

```text
8.1.x  8.2.x  8.3.x  8.4.x  8.5.x  8.6.x
```

There is no `8.0.x`: native enums arrived in PHP 8.1. `develop` follows the newest line.

## Public API invariants

- The public API is the `Pharaonic\SmartEnum\SmartEnum` trait: the methods pinned by `tests/Unit/StructureTest.php`, the `is<Case>()` checks resolved by `__call()`, and the optional global `smart_enum_label()` hook. `CaseMethods` is `@internal`.
- The trait's FQCN stays `Pharaonic\SmartEnum\SmartEnum` on every line. It predates the `Concerns/` folder and the `Has`/`Can`/`-able` trait names, and every consumer enum imports it, so it is not moved or renamed.
- The trait never redefines `cases()`, `from()` or `tryFrom()` and declares no magic method besides `__call()`.
- Values are compared strictly (`===`). Unit enums use the case name wherever a backing value is expected.
- `is<Case>()` names are built from ASCII letters only and never depend on the process locale. A check shared by two cases throws `BadMethodCallException`; any other unknown call throws PHP's own `Error` message.
- Adding a public method can collide with methods in users' enums, so new methods need an issue discussion first.

## Package-specific constraints

- No runtime dependencies and no required extensions.
- CI installs a Turkish locale on Linux so the locale test runs instead of being skipped.

## Branch notes

Tooling follows each line's PHP. `8.6.x` uses Pest 5 on PHPUnit 13.4 and Pint's `per` preset. PHPStan analyses `src/` and `tests/Fixtures/`, because the trait is only analysed where an enum uses it.

## Documentation

https://pharaonic.dev/packages/php/smart-enum

Keep this file factual and package-specific. General Pharaonic engineering policy belongs in the private engineering repository, not here.
