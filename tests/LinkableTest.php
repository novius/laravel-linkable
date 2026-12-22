<?php

namespace Novius\LaravelLinkable\Tests;

use Novius\LaravelLinkable\Facades\Linkable;
use Novius\LaravelLinkable\Service\LinkableService;
use Novius\LaravelLinkable\Tests\Models\ChildLinkableModel;
use Novius\LaravelLinkable\Tests\Models\LinkableModel;

class LinkableTest extends TestCase
{
    /* --- LinkableTest Tests --- */

    /** @test */
    public function model_resolve_binding_ok(): void
    {
        $linkable = LinkableModel::factory()->contextDefault()->published()->create();
        $response = $this->get('/model/'.$linkable->id);

        $response->assertStatus(200);
    }

    /** @test */
    public function model_resolve_binding_ko_published(): void
    {
        $linkable = LinkableModel::factory()->contextDefault()->create();
        $response = $this->get('/model/'.$linkable->id);

        $response->assertStatus(404);
    }

    /** @test */
    public function model_resolve_binding_ko_context(): void
    {
        $linkable = LinkableModel::factory()->published()->create();
        $response = $this->get('/model/'.$linkable->id);

        $response->assertStatus(404);
    }

    /** @test */
    public function model_resolve_binding_preview_token(): void
    {
        $linkable = LinkableModel::factory()->contextDefault()->create();
        $response = $this->get('/model/'.$linkable->id.'?previewToken='.$linkable->preview_token);

        $response->assertStatus(200);
    }

    /** @test */
    public function models_lists_the_configured_and_added_models(): void
    {
        $service = new LinkableService(['linkable_models' => [LinkableModel::class]]);

        $this->assertSame([LinkableModel::class], $service->models()->all());

        $service->addModels([ChildLinkableModel::class]);

        // The parent class is left out when its child class is listed
        $this->assertSame([ChildLinkableModel::class], $service->models()->all());
    }

    /** @test */
    public function models_is_available_on_the_facade(): void
    {
        Linkable::addModels([LinkableModel::class]);

        $this->assertContains(LinkableModel::class, Linkable::models());
    }
}
