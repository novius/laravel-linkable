<?php

namespace Novius\LaravelLinkable;

use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Livewire\LivewireManager;
use Novius\LaravelLinkable\Livewire\LinkableFields;
use Novius\LaravelLinkable\Service\LinkableService;

class LaravelLinkableServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'laravel-linkable');

        $this->publishes([__DIR__.'/../config/laravel-linkable.php' => config_path('laravel-linkable.php')], 'config');

        $this->loadTranslationsFrom(__DIR__.'/../lang', 'laravel-linkable');
        $this->publishes([__DIR__.'/../lang' => lang_path('vendor/laravel-linkable')], 'lang');

        if (class_exists('Livewire\Livewire')) {
            /** @phpstan-ignore-next-line  */
            if (method_exists(LivewireManager::class, 'addNamespace')) {
                Livewire::addNamespace(
                    'laravel-linkable',
                    classNamespace: 'Novius\\LaravelLinkable\\Livewire',
                    classPath: __DIR__.'/Livewire',
                );
            } else {
                Livewire::component('laravel-linkable::linkable-fields', LinkableFields::class);
            }
        }
    }

    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/laravel-linkable.php', 'laravel-linkable',
        );

        $this->app->singleton(LinkableService::class, function () {
            return new LinkableService(config('laravel-linkable'));
        });
    }
}
