<?php

namespace Tests\Feature;

use App\Models\HomeMaterial;
use App\Models\HomeMaterialItem;
use Database\Seeders\HomeMaterialItemSeeder;
use Database\Seeders\HomeMaterialSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeMaterialsTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_uses_visible_material_content(): void
    {
        HomeMaterial::query()->create([
            'headline' => ['en' => 'Custom material headline'],
            'body' => ['en' => 'Custom material body'],
        ]);

        HomeMaterialItem::query()->create([
            'title' => ['en' => 'Custom material'],
            'image_path' => 'images/materials/800x1200_card_vertical_planks_engineered-european-oak-flooring.webp',
            'image_position' => 'object-[50%_50%]',
            'cta_url' => '/collections/wide-planks',
            'sort_order' => 10,
            'is_visible' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Custom material headline');
        $response->assertSee('Custom material body');
        $response->assertSee('Custom material');
        $response->assertSee('href="/collections/wide-planks"', false);
    }

    public function test_home_material_seeded_content_matches_current_design_copy(): void
    {
        $this->seed([
            HomeMaterialSeeder::class,
            HomeMaterialItemSeeder::class,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('One material. Every surface.');
        $response->assertSee('Produced from the same batch and finish for complete visual continuity across every element.');
        $response->assertSee('Wall Panels');
        $response->assertSee('href="/collections/wide-planks"', false);
        $response->assertSee('href="/collections/parquet-patterns"', false);
        $response->assertSee('href="/collections/stairs-treads"', false);
        $response->assertSee('href="/collections/wall-panels"', false);
        $response->assertDontSee('No variation. No approximation.');
    }
}
