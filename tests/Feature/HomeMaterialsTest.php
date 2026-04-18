<?php

namespace Tests\Feature;

use App\Models\HomeMaterial;
use App\Models\HomeMaterialItem;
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
            'image_path' => 'images/materials/planks.png',
            'image_position' => 'object-[50%_50%]',
            'sort_order' => 10,
            'is_visible' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Custom material headline');
        $response->assertSee('Custom material body');
        $response->assertSee('Custom material');
    }
}
