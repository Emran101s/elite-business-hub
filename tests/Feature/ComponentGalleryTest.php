<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\ModuleRegistry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComponentGalleryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_the_gallery_is_offered_in_local_development(): void
    {
        $this->app->detectEnvironment(fn (): string => 'local');

        $this->actingAs(User::factory()->create())->get('/')
            ->assertOk()
            ->assertSee('data-module="gallery"', false)
            ->assertSee('Examples only.')
            ->assertSee('id="gallery-left-search"', false)
            ->assertSee('id="gallery-right-search"', false);
    }

    public function test_the_gallery_and_its_placeholders_are_absent_elsewhere(): void
    {
        foreach (['production', 'staging', 'testing'] as $environment) {
            $this->app->detectEnvironment(fn (): string => $environment);

            $this->assertArrayNotHasKey('gallery', ModuleRegistry::all());
        }

        $this->app->detectEnvironment(fn (): string => 'production');

        $this->actingAs(User::factory()->create())->get('/')
            ->assertOk()
            ->assertDontSee('data-module="gallery"', false)
            ->assertDontSee('Example row');
    }
}
