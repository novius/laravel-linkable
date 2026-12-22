<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Novius\LaravelLinkable\Facades\Linkable;
use Novius\LaravelLinkable\Livewire\LinkableFields;
use Novius\LaravelLinkable\Service\LinkableService;
use Novius\LaravelLinkable\Tests\Models\ChildLinkableModel;
use Novius\LaravelLinkable\Tests\Models\LinkableModel;
use Novius\LaravelLinkable\Tests\Models\TranslatableLinkableModel;

it('resolves the route binding of a published model', function () {
    $linkable = LinkableModel::factory()->contextDefault()->published()->create();

    $this->get('/model/'.$linkable->id)->assertOk();
});

it('does not resolve the route binding of a model that is not published', function () {
    $linkable = LinkableModel::factory()->contextDefault()->create();

    $this->get('/model/'.$linkable->id)->assertNotFound();
});

it('does not resolve the route binding of a model out of the query of its config', function () {
    $linkable = LinkableModel::factory()->published()->create();

    $this->get('/model/'.$linkable->id)->assertNotFound();
});

it('resolves the route binding of a model that is not published with its preview token', function () {
    $linkable = LinkableModel::factory()->contextDefault()->create();

    $this->get('/model/'.$linkable->id.'?previewToken='.$linkable->preview_token)->assertOk();
});

it('lists the configured and added models', function () {
    $service = new LinkableService(['linkable_models' => [LinkableModel::class]]);

    expect($service->models()->all())->toBe([LinkableModel::class]);

    $service->addModels([ChildLinkableModel::class]);

    // The parent class is left out when its child class is listed
    expect($service->models()->all())->toBe([ChildLinkableModel::class]);
});

it('lists the models on the facade', function () {
    Linkable::addModels([LinkableModel::class]);

    expect(Linkable::models())->toContain(LinkableModel::class);
});

it('only lists the links of the given locale', function () {
    // Inserted without the model events: Translatable only accepts the installed locales
    DB::table('translatable_linkable_models')->insert(collect(['en', 'fr'])->map(fn (string $locale) => [
        'title' => 'Title '.$locale,
        'description' => '',
        'context' => 'default',
        'preview_token' => 'token',
        'locale' => $locale,
    ])->all());
    $service = new LinkableService(['linkable_models' => [TranslatableLinkableModel::class]]);

    expect($service->links([], 'fr')->pluck('label')->all())->toBe(['Title fr'])
        ->and($service->links()->pluck('label')->all())->toBe(['Title en', 'Title fr']);
});

it('lists the groups of the models and of the routes', function () {
    Route::get('contact', fn () => 'contact')->name('contact');
    Route::get('legal', fn () => 'legal')->name('legal');
    Route::getRoutes()->refreshNameLookups();
    $service = new LinkableService([
        'linkable_models' => [LinkableModel::class],
        'linkable_routes' => ['contact' => 'Contact', 'legal' => 'Legal notice'],
    ]);

    expect($service->groups()->all())->toBe([
        LinkableModel::class => 'Model',
        'route' => trans('laravel-linkable::linkable.route_group'),
    ]);
});

it('only instantiates the linkable models offered by the field', function () {
    Linkable::addModels([LinkableModel::class]);
    $isLinkableGroup = fn (array $linkableClasses, string $group) => (function () use ($linkableClasses, $group) {
        $this->linkableClasses = $linkableClasses;

        return $this->isLinkableGroup($group);
    })->call(new LinkableFields);

    expect($isLinkableGroup([], LinkableModel::class))->toBeTrue()
        ->and($isLinkableGroup([], DB::class))->toBeFalse()
        ->and($isLinkableGroup(['route'], LinkableModel::class))->toBeFalse();
});
