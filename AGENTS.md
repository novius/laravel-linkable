# Laravel Linkable

This repository is a Laravel package: it gives Eloquent models a URL (`url()`, `previewUrl()`, route binding with
preview) and offers Nova and Filament fields to pick a link to a model or to a route. Keep the package focused,
idiomatic, and easy for Laravel developers to install, test, and maintain.

## Package Conventions

- Use Laravel-native package APIs and the existing service provider shape before adding abstractions.
- Keep package names, namespaces, Composer metadata, publish tags, documentation, and examples aligned with `novius/laravel-linkable`.
- Add only the files and dependencies needed for the package behavior being implemented.
- Prefer explicit Laravel package code over helper abstractions unless the extension point is real.
- Keep tests focused on observable package behavior through public APIs, service provider wiring, commands, routes, published resources, and documentation promises.
- Every user-facing change adds its entry under `## [Unreleased]` of `CHANGELOG.md` in the same change. The CI releases from `CHANGELOG.md` (README, "Publishing a release"): never tag or create a release by hand.
- Compatibility: `composer.json` allows every PHP and Laravel version the code supports (PHP 8.2+, Laravel 10 to 13); the CI tests those that can still be installed. Adding a version is a minor, dropping one is a major. Do not use an API missing from the lowest allowed version.

## Package Design

- A model is linkable when it uses the `Traits\Linkable` trait and returns a `Configs\LinkableConfig` from `linkableConfig()`: route name and parameter (or a URL callback), option label, group and search columns, and the queries of the options and of the route binding.
- `Service\LinkableService`, a singleton behind the `Linkable` facade, keeps the registry of the linkable models (`linkable_models`, models found in `autoload_models_in`, `addModels()`, read by `models()`) and of the linkable routes (`linkable_routes`, `addRoutes()`). A link is stored as `<type>:<id>`, where the type is a model class or `route`, and resolved by `getLink()`.
- URLs go through `Linkable::route()` / `Linkable::hasRoute()`, which a project can replace with `setRouteCallback()` / `setHasRouteCallback()` for localized routes. Locales come from `novius/laravel-translatable` when the model uses it, otherwise from a `getLocale()` method; `disable_localization` turns them off.
- Filament, Nova and Livewire are optional: their integrations (`Filament\Forms\Components\Linkable`, `Nova\Fields\Linkable`, `Livewire\LinkableFields`) must not be loaded when the dependency is missing.
- The package is used by the Novius Filament stack (`novius/novius-stack-filament`) and by other Novius packages: a change of its config keys, publish tags or public API is a breaking change for them.

## Quick Commands

- Full validation: `composer test`
- Formatting check: `composer lint:check`
- Static analysis: `composer analyse`
- Pest tests: `composer test:unit`
- Workbench build: `composer build`
- Workbench server: `composer serve`

## Local Skills

- `package-scaffold`: use when adding package capabilities or wiring them through the service provider, including commands, migrations, routes, config, views, translations, assets, middleware, publish tags, workbench files, and console-only behavior.
- `package-testing`: use when adding or changing package tests with Pest 4 and Orchestra Testbench.
- `package-release`: use when preparing changelog, release notes, tags, or GitHub release workflow changes.
- `package-compatibility`: use when reviewing code, dependencies, or CI against the PHP and Laravel support matrix.
