# Laravel Linkable

[![Tests](https://github.com/novius/laravel-linkable/actions/workflows/tests.yml/badge.svg?branch=main)](https://github.com/novius/laravel-linkable/actions/workflows/tests.yml)
[![Packagist Release](https://img.shields.io/packagist/v/novius/laravel-linkable.svg?maxAge=1800&style=flat-square)](https://packagist.org/packages/novius/laravel-linkable)
[![License: AGPL v3](https://img.shields.io/badge/License-AGPL%20v3-blue.svg)](http://www.gnu.org/licenses/agpl-3.0)


## Introduction

A package to manage Laravel Eloquent models linkable.

Provide a Linkable Nova Field.

## Requirements

| | Allowed | Tested by the CI |
|---|---|---|
| PHP | 8.2 or higher | 8.3, 8.4, 8.5 |
| Laravel | 10, 11, 12, 13 | 12, 13 |
| Filament (optional) | 4, 5 | 4, 5 |
| Nova (optional) | 4, 5 | 5 |

The CI tests the allowed versions that can still be installed: every Laravel 10 and 11 release is affected by a
security advisory, which Composer refuses to install, Nova 4 does not support Laravel 12, and the development tools
(Pest 4, Pint) require PHP 8.3. A job also runs the tests with the lowest allowed dependencies.

## Installation

You can install the package via composer:

```bash
composer require novius/laravel-linkable
```

Optionally, you can also: 

```bash
php artisan vendor:publish --tag=laravel-linkable-config
php artisan vendor:publish --tag=laravel-linkable-lang
```

## Usage

### Eloquent Model Trait

```php
namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Novius\LaravelLinkable\Configs\LinkableConfig;
use Novius\LaravelLinkable\Traits\Linkable;

class Post extends Model {
    use Linkable;
    ...

    public function linkableConfig(): LinkableConfig
    {
        return new LinkableConfig(
            // To retrieve an instance url, you can define the getUrlCallback
            getUrlCallback: function (Model $model, array $extraParameters = []) {
                return route('post_route', [
                    ...$extraParameters,
                    'post' => $model,
                ], true, $model->locale);
            },

            // Or you can just define the route name and the route name parameter
            routeName: 'post_route',
            routeParameterName: 'post',

            optionLabel: 'title', // Required. A field of your model or a closure (taking the model instance as parameter) returning a label. Use to display a model instance in the Linkable Nova/Filament field
            optionGroup: 'My model', // Required. The name of the group of the model in the Linkable Nova/Filament field
            optionSearch: ['title', 'slug'], // Optional. The columns used for searching in the Linkable Nova/Filament field. Default to optionLabel if it is a string.
            optionsQuery: function (Builder $query) { // Optional. To modify the default query to populate the Linkable Nova/Filament field
                $query->published();
            },
            resolveQuery: function (Builder $query) { // Optional. The base query to resolve the model binding
                $query->where('locale', app()->getLocale());
            },
            resolveNotPreviewQuery: function (Builder $query) { // Optional. The query to resolve the model binding when not in preview mode
                $query->published();
            },
            previewTokenField: 'preview_token' // Optional. The field that contains the preview token of the model
        );
    }
```

Now you can do that:

```php

// In your route file, if you choose to work with `routeName` and `routeParameterName`
Route::get('post/{post}', function (Post $post) {
    // ...
})->name('post_route');

$post = Post::first();
$post->url();
$post->previewUrl();
```

### Nova

If you use Laravel Nova, you can now use the Linkable field :

```php
<?php

use Novius\LaravelLinkable\Nova\Fields\Linkable;

class MyResource extends Resource
{
    public static $model = \App\Models\MyResource::class;

    public function fields(NovaRequest $request)
    {
        return [
            // ...

            Linkable::make('Link', 'link')
                ->optionsClasses([  // Optional: if you want to restrict link types 
                    'route',
                    OtherModel::class,                     
                ]),
        ];
    }
}
```

If you want that the Linkable field use locale but your model does not use it directly, you can define a getLocale method in your model:

```php
class MyModel extends \Illuminate\Database\Eloquent\Model
{
    public function getLocale()
    {
        return $this->parentRelation?->locale;
    }
}
```

### Filament

If you use Laravel Filament, you can now use the Linkable field :

```php
<?php

use Novius\LaravelLinkable\Filament\Forms\Components\Linkable;

class MyResource extends Resource
{
    public static $model = \App\Models\MyResource::class;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // ...
    
                Linkable::make('link')
                    ->label('Link')
                    ->setLinkableClasses([  // Optional: if you want to restrict link types 
                        'route',
                        OtherModel::class,                     
                    ])
                    ->setLocale('fr'), // Optional: if you want to predefine locale
            ]);
    }
}

```

### Retrieving link

Now you can do that:

```php
use Novius\LaravelLinkable\Facades\Linkable;

$model = MyResource::first();
echo Linkable::getLink($model->link);
```

#### Configuration

```php
return [
    // Laravel Linkable will autoload all Model using Linkable trait in this directory
    'autoload_models_in' => app_path('Models'),

    // The guard name to preview a model without using the preview token
    'guard_preview' => null,

    /*
     * Sometimes you need to link items that are not objects.
     *
     * This config allows you to link routes.
     *     For instance: 'contact' => 'page.contact'
     *
     * "contact" will be the parameter of the laravel function route().
     * "page.contact" will be the parameter of the laravel function trans().
     */
    'linkable_routes' => [
        'my_route' => 'My route',    
    ],

    /*
     * If you want to add specific models that use the linkable trait and that do not appear in your `autoload_models_in` directory
     */
    'linkable_models' => [
        \Provider\Package\Models\Model::class,
    ],

    // Set to `true` if you don't want to use localization
    'disable_localization' => false,
];
```

#### Linkable models

`Linkable::models()` lists the linkable models: those of `linkable_models`, those found in `autoload_models_in` and
those added by a package with `Linkable::addModels()`. A model whose child class is also listed is left out.

```php
use Novius\LaravelLinkable\Facades\Linkable;

Linkable::addModels([\Provider\Package\Models\Model::class]);
Linkable::models(); // Collection of the class names
```

If you want to customize the way Linkable generates URLs (by default the native `route()` method of Laravel), you can define your own method.
Indispensable if you use a localization package for the routes.
Add this in your ServiceProvider:

```php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Novius\LaravelLinkable\Facades\Linkable;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->app->booted(function () {
            Linkable::setRouteCallback(static function (string $name, array $parameters = [], ?string $locale = null) {
                // This is an example of a package adding a `locale` to the route method
                return route($name, $parameters, true, $locale);
            });
            Linkable::setHasRouteCallback(static function (string $name, ?string $locale = null) {
                // This is an example of a package adding a `hasLocalized` method on Route facade
                return Route::hasLocalized($name, $locale);
            });
        });
    }
}
```

## Development

```bash
composer lint        # fix the code style with Laravel Pint
composer test        # code style check, static analysis (PHPStan) and tests (Pest)
composer test:unit   # tests only
composer serve       # run the workbench application
```

Laravel Nova, a development dependency, is installed from its private repository: Composer asks for a Nova license.

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

### Publishing a release

Releases and their tags are created by the CI, never by hand:

1. In `CHANGELOG.md`, rename `## [Unreleased](…/compare/x.y.z...HEAD)` to
   `## [x.y.z](https://github.com/novius/laravel-linkable/compare/<previous>...x.y.z) - YYYY-MM-DD`, then reopen
   an empty `## [Unreleased](https://github.com/novius/laravel-linkable/compare/x.y.z...HEAD)` above it.
2. Commit and push to `main` (or to a maintenance branch `n.x`). Once all the jobs of the `tests` workflow pass, its
   `release` job creates the GitHub release `x.y.z` and its tag on the pushed commit, with the `x.y.z` section of
   `CHANGELOG.md` as release notes. If the tag already exists (push without a version bump), it does nothing.

A version bumped in `CHANGELOG.md` is therefore released as soon as it reaches `main`.

## Contributing

Contributions are welcome! Leave an issue on GitHub, or create a Pull Request.

## Licence

This package is under [GNU Affero General Public License v3](http://www.gnu.org/licenses/agpl-3.0.html) or (at your option) any later version.
