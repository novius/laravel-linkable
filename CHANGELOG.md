# Changelog

All notable changes to `novius/laravel-linkable` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased](https://github.com/novius/laravel-linkable/compare/2.2.0...HEAD)

## [2.2.0](https://github.com/novius/laravel-linkable/compare/2.1.3...2.2.0) - 2026-12-22

### Added

- `Linkable::models()` lists the linkable models: those of `linkable_models`, those found in `autoload_models_in` and
  those added by `Linkable::addModels()`, without a model whose child class is also listed.
- The publish tags `laravel-linkable-config` and `laravel-linkable-lang`. The generic tags `config` and `lang` still
  work.

### Changed

- PHP is required as `^8.2` instead of `>=8.2`.

### Fixed

- The test route `/model/{model}` is no longer registered in the tests of the projects that install the package.
- The Filament field no longer fails to display the label of a selected route.
- `Linkable::getModelLocale()` returns `null` for the class name of a translatable model instead of failing.
- `Linkable::links()` given a locale filters the models using `novius/laravel-translatable` by this locale: the
  options of the Nova field are now those of the locale of the edited model.
- `Linkable::groups()` gives the group of the routes under the `route` key: the routes can be picked again in the
  Filament field.
- The Filament field only instantiates the linkable models it offers, not any class sent by the browser.

## [2.1.3](https://github.com/novius/laravel-linkable/compare/2.1.2...2.1.3) - 2026-06-26

### Fixed

- `Linkable::hasRoute()` when the `Route` facade has a `hasLocalized` macro.

## [2.1.2](https://github.com/novius/laravel-linkable/compare/2.1.1...2.1.2) - 2026-05-11

### Added

- Laravel 13 compatibility.

## [2.1.1](https://github.com/novius/laravel-linkable/compare/2.1.0...2.1.1) - 2026-03-05

### Fixed

- The Filament field with a locale. The Nova field with a locale is improved. `$this` is bound to the model in all the
  closures of the config.

## [2.1.0](https://github.com/novius/laravel-linkable/compare/2.0.0...2.1.0) - 2026-02-24

### Added

- A search option for `Linkable::links()`.
- `novius/laravel-translatable` 2 compatibility.

## [2.0.0](https://github.com/novius/laravel-linkable/compare/1.1.1...2.0.0) - 2026-02-18

### Added

- A Filament field, compatible with Filament 4 and 5, with `setLocale()`.
- `Linkable::hasRoute()`.
- The `LinkableChanged` event.
- The config `disable_localization`.

### Removed

- The config `use_localization`: see [UPGRADE](UPGRADE.md).

## [1.1.1](https://github.com/novius/laravel-linkable/compare/1.1.0...1.1.1) - 2025-04-03

### Fixed

- The tests of the projects no longer fail when the `tests` directory of the package is missing.

## [1.1.0](https://github.com/novius/laravel-linkable/compare/1.0.5...1.1.0) - 2025-03-13

### Added

- Laravel 12 compatibility.

## [1.0.5](https://github.com/novius/laravel-linkable/compare/1.0.4...1.0.5) - 2025-02-12

### Fixed

- `linkableItems()` of the `Linkable` trait only filters by locale when one is passed.

## [1.0.4](https://github.com/novius/laravel-linkable/compare/1.0.3...1.0.4) - 2025-01-30

### Fixed

- The Nova field on a translatable model, at creation.

## [1.0.3](https://github.com/novius/laravel-linkable/compare/1.0.2...1.0.3) - 2025-01-29

### Added

- Localization management.

## [1.0.2](https://github.com/novius/laravel-linkable/compare/1.0.1...1.0.2) - 2025-01-24

### Fixed

- `Linkable::getLink()` when the model is not found.

## [1.0.1](https://github.com/novius/laravel-linkable/compare/1.0.0...1.0.1) - 2024-08-07

### Fixed

- The `guard_preview` config was read from the wrong config file.
- The publication of the config file.

## [1.0.0](https://github.com/novius/laravel-linkable/releases/tag/1.0.0) - 2024-08-06

- Initial release.
