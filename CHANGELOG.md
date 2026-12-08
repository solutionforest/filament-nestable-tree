# Changelog

All notable changes to `filament-nestable-tree` will be documented in this file.

## 1.1.0 - 2026-12-08

### Improvements

- Add a visible drag handle to draggable nodes.
- Refine the default row, toolbar, search and empty-state styling, including dark mode and compact screens.
- Add messages for 37 locales, including Arabic, Bengali, Catalan, Chinese (Simplified, Hong Kong and Taiwan), Czech, Danish, Dutch, English, Finnish, French, German, Greek, Hebrew, Hindi, Hungarian, Indonesian, Italian, Japanese, Korean, Malay, Norwegian, Persian, Polish, Portuguese (generic, Brazil and Portugal), Romanian, Russian, Slovak, Spanish, Swedish, Thai, Turkish, Ukrainian and Vietnamese.

### Internal

- Test Laravel 12 against Filament 4 and 5. Laravel 11 is no longer installed because it has reached end of life and Composer blocks its releases due to open security advisories.
- Remove the version-specific `Testable` PHPDoc so PHPStan passes with both Livewire 3 and 4.

**Full Changelog**: https://github.com/solutionforest/filament-nestable-tree/compare/1.0.2...1.1.0

## 1.0.2 - 2026-05-27

### Bug Fixes

- Fix: remove setting navigation icon while creating tree widget in command

**Full Changelog**: https://github.com/solutionforest/filament-nestable-tree/compare/1.0.1...1.0.2

## 1.0.1 - 2026-05-26

### Bug Fixes

- Fix:add missing cluster property to tree generator

**Full Changelog**: https://github.com/solutionforest/filament-nestable-tree/compare/1.0.0...1.0.1

## 1.0.0 - 2026-05-19

- initial release
