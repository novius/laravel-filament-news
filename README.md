<div align="center">

# Laravel Filament News

[![Tests](https://github.com/novius/laravel-filament-news/actions/workflows/tests.yml/badge.svg?branch=main)](https://github.com/novius/laravel-filament-news/actions/workflows/tests.yml)
[![Packagist Release](https://img.shields.io/packagist/v/novius/laravel-filament-news.svg?maxAge=1800&style=flat-square)](https://packagist.org/packages/novius/laravel-filament-news)
[![License: AGPL v3](https://img.shields.io/badge/License-AGPL%20v3-blue.svg)](http://www.gnu.org/licenses/agpl-3.0)

</div>

## Introduction

This [Laravel Filament](https://filamentphp.com/) package allows you to manage Post news in your Laravel Filament admin panel.  
You will be able to create posts, categories and tags.  
You can attach multiple categories and tags to a post. Categories can be viewed as a listing page.

## Requirements

| | Allowed | Tested by the CI |
|---|---|---|
| PHP | 8.2 or higher | 8.3, 8.4, 8.5 |
| Laravel | 11, 12, 13 | 12, 13 |
| Filament | 4, 5 | 4, 5 |

The CI tests the allowed versions that can still be installed: every Laravel 11 release is affected by a security
advisory, which Composer refuses to install, and the development tools (Pest 4, Pint) require PHP 8.3. A job also runs
the tests with the lowest allowed dependencies.

## Installation

You can install the package via composer:

```bash
composer require novius/laravel-filament-news
```

Run migrations with:

```bash
php artisan migrate
```

In your `AdminFilamentPanelProvider` add the `NewsPlugin`:

```php
use Novius\LaravelFilamentNews\Filament\NewsPlugin;

class AdminFilamentPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            // ...
            ->plugins([
                NewsPlugin::make(),
            ])
            // ...
            ;
    }
}
```

## Configuration

You can optionally publish the config file with:

```bash
php artisan vendor:publish --tag="laravel-filament-news-config"
```

This will allow you to:  
* define the name of the routes and their parameter
* override resource or model classes
* define the navigation group of the resources (none by default)
* define locales used

```php
// config/laravel-filament-news.php

return [
    /*
     * Resources used to manage your posts. 
     */
    'resources' => [
        'post' => \Novius\LaravelFilamentNews\Filament\Resources\Posts\PostResource::class,
        'category' => \Novius\LaravelFilamentNews\Filament\Resources\Categories\CategoryResource::class,
        'tag' => \Novius\LaravelFilamentNews\Filament\Resources\Tags\TagResource::class,
    ],

    /*
     * Models used to manage your posts.
     */
    'models' => [
        'post' => \Novius\LaravelFilamentNews\Models\NewsPost::class,
        'category' => \Novius\LaravelFilamentNews\Models\NewsCategory::class,
        'tag' => \Novius\LaravelFilamentNews\Models\NewsTag::class,
    ],

    /*
     * Navigation group in which the news resources are displayed. By default, no group.
     * Can be the key of a group declared by the panel (`->navigationGroups()`), a label or an enum. The value is
     * passed to Filament as is: for a translated label, declare the group in the panel, under a key, with a
     * translated label.
     */
    'navigation_group' => null,

    // If you want to restrict the list of possible locals. By default, uses all the locals installed
    'locales' => [
        // 'en',
    ],

    /*
     * The route name used to display news posts and categories.
     */
    'front_routes_name' => [
        'posts' => null,
        'post' => null,
        'categories' => null,
        'category' => null,
        'tag' => null,
    ],

    /*
     * The route name used to display news posts and categories.
     */
    'front_routes_parameters' => [
        'post' => null,
        'category' => null,
        'tag' => null,
    ],
];
```

## Front Stuff

If you want a pre-generated front controller and routes, you can run following command :

```shell
php artisan news-manager:publish-front {--without-categories} {--without-tags} 
``` 

This command appends routes to `routes/web.php` and creates a new `App\Http\Controllers\NewsController`.

You can then customize your routes and your controller.

In views called by the controller use the documentation of [laravel-meta](https://github.com/novius/laravel-meta?tab=readme-ov-file#front) to implement meta tags

## Migrations and lang files

If you want to customize the migrations or lang files, you can publish them with:

```bash
php artisan vendor:publish --tag="laravel-filament-news-migrations"
```

```bash
php artisan vendor:publish --tag="laravel-filament-news-lang"
```

The `laravel-filament-news` tag publishes the config, the migrations and the lang files at once. The former `config`,
`migrations` and `lang` tags still work.

## Development

```bash
composer lint        # fix the code style with Laravel Pint
composer test        # code style check, static analysis (PHPStan) and tests (Pest)
composer test:unit   # tests only
composer serve       # run the workbench application
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

### Publishing a release

Releases and their tags are created by the CI, never by hand:

1. In `CHANGELOG.md`, rename `## [Unreleased](…/compare/x.y.z...HEAD)` to
   `## [x.y.z](https://github.com/novius/laravel-filament-news/compare/<previous>...x.y.z) - YYYY-MM-DD`, then reopen
   an empty `## [Unreleased](https://github.com/novius/laravel-filament-news/compare/x.y.z...HEAD)` above it.
2. Commit and push to `main` (or to a maintenance branch `n.x`). Once all the jobs of the `tests` workflow pass, its
   `release` job creates the GitHub release `x.y.z` and its tag on the pushed commit, with the `x.y.z` section of
   `CHANGELOG.md` as release notes. If the tag already exists (push without a version bump), it does nothing.

A version bumped in `CHANGELOG.md` is therefore released as soon as it reaches `main`.

## Contributing

Contributions are welcome! Leave an issue on GitHub, or create a Pull Request.

## Licence

This package is under [GNU Affero General Public License v3](http://www.gnu.org/licenses/agpl-3.0.html) or (at your option) any later version.
