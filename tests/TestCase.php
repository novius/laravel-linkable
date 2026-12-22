<?php

namespace Novius\LaravelLinkable\Tests;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Routing\Router;
use LaravelLang\Config\ServiceProvider as LaravelLangConfigServiceProvider;
use LaravelLang\Locales\ServiceProvider as LaravelLangLocalesServiceProvider;
use Livewire\LivewireServiceProvider;
use Novius\LaravelLinkable\LaravelLinkableServiceProvider;
use Novius\LaravelLinkable\Tests\Http\Controllers\LinkableController;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();

        Factory::guessFactoryNamesUsing(
            static function (string $modelName) {
                return 'Novius\\LaravelLinkable\\Tests\\Database\\Factories\\'.class_basename($modelName).'Factory';
            },
        );

        $this->setUpDatabase($this->app);
    }

    protected function getPackageProviders($app): array
    {
        return [
            // The installed locales, read by Translatable
            LaravelLangConfigServiceProvider::class,
            LaravelLangLocalesServiceProvider::class,
            LivewireServiceProvider::class,
            LaravelLinkableServiceProvider::class,
        ];
    }

    /**
     * The route of the linkable model of the tests (`routeName` of its config).
     *
     * @param  Router  $router
     */
    protected function defineRoutes($router): void
    {
        $router->middleware(SubstituteBindings::class)->get('/model/{model}', [LinkableController::class, 'show']);
    }

    public function getEnvironmentSetUp($app): void
    {
        $app['config']->set('database.default', 'sqlite');
        $app['config']->set('database.connections.sqlite', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
    }

    protected function setUpDatabase($app): void
    {
        $this->loadLaravelMigrations();

        $app['db']
            ->connection()
            ->getSchemaBuilder()
            ->create('linkable_models', function (Blueprint $table) {
                $table->increments('id');
                $table->string('title');
                $table->text('description');
                $table->string('context');
                $table->string('preview_token');
                $table->boolean('published')->default(false);
                $table->timestamps();
            });

        $app['db']
            ->connection()
            ->getSchemaBuilder()
            ->create('translatable_linkable_models', function (Blueprint $table) {
                $table->increments('id');
                $table->string('title');
                $table->text('description');
                $table->string('context');
                $table->string('preview_token');
                $table->boolean('published')->default(false);
                $table->string('locale');
                $table->unsignedInteger('locale_parent_id')->nullable();
                $table->timestamps();
            });
    }
}
