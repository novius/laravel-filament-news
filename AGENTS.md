# Laravel Filament News

This repository is a Laravel package: a Filament plugin to manage news posts, categories and tags. Keep the package
focused, idiomatic, and easy for Laravel developers to install, test, and maintain.

## Package Conventions

- Use Laravel-native package APIs and the existing service provider shape before adding abstractions.
- Keep package names, namespaces, Composer metadata, publish tags, documentation, and examples aligned with `novius/laravel-filament-news`.
- Add only the files and dependencies needed for the package behavior being implemented.
- Prefer explicit Laravel package code over helper abstractions unless the extension point is real.
- Keep tests focused on observable package behavior through public APIs, service provider wiring, commands, routes, published resources, and documentation promises.
- Every user-facing change adds its entry under `## [Unreleased]` of `CHANGELOG.md` in the same change. The CI releases from `CHANGELOG.md` (README, "Publishing a release"): never tag or create a release by hand.
- Compatibility: `composer.json` allows every Laravel and Filament major the code supports; the CI tests those that can still be installed. Adding a version is a minor, dropping one is a major. Do not use an API missing from the lowest allowed major.

## Package Design

- The resources and models are configurable (`resources.*`, `models.*` of `config/laravel-filament-news.php`) and read through `Services\NewsService`, behind the `News` facade: code must go through `News::get*Resource()` / `News::get*Model()`, never the default classes. The service checks that a configured resource is a Filament resource.
- `navigation_group` is passed to Filament as is, like in the other Novius Filament packages: the key of a group declared by the panel, a label, or an enum. Never translate it.
- The package is used by the Novius Filament stack (`novius/novius-stack-filament`): a change of its config keys, publish tags or public API is a breaking change for it.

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
