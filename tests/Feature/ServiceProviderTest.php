<?php

use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Novius\LaravelLinkable\Facades\Linkable;
use Novius\LaravelLinkable\LaravelLinkableServiceProvider;
use Novius\LaravelLinkable\Livewire\LinkableFields;
use Novius\LaravelLinkable\Service\LinkableService;

it('merges the config of the package', function () {
    expect(config('laravel-linkable.linkable_routes'))->toBe([])
        ->and(config('laravel-linkable.disable_localization'))->toBeFalse();
});

it('resolves a single service behind the facade', function () {
    expect(Linkable::getFacadeRoot())->toBeInstanceOf(LinkableService::class)
        ->and(app(LinkableService::class))->toBe(app(LinkableService::class));
});

it('loads the views and the translations of the package', function () {
    expect(view()->exists('laravel-linkable::linkable'))->toBeTrue()
        ->and(view()->exists('laravel-linkable::linkable-fields'))->toBeTrue()
        ->and(trans('laravel-linkable::linkable.route_group'))->toBe('Routes');
});

it('registers the Livewire component of the field', function () {
    expect(Livewire::new('laravel-linkable::linkable-fields'))->toBeInstanceOf(LinkableFields::class);
});

it('publishes the files of the package under its tags', function (string $tag) {
    expect(ServiceProvider::pathsToPublish(LaravelLinkableServiceProvider::class, $tag))->not->toBeEmpty();
})->with([
    'laravel-linkable-config',
    'laravel-linkable-lang',
    'config',
    'lang',
]);
