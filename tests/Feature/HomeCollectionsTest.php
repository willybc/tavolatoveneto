<?php

namespace Tests\Feature;

use App\Models\HomeCollection;
use App\Models\HomeCollectionItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeCollectionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_uses_visible_collection_content(): void
    {
        HomeCollection::query()->create([
            'eyebrow' => ['en' => 'Custom collections'],
            'cta_label' => ['en' => 'Open catalog'],
            'cta_url' => '#custom-collections',
        ]);

        HomeCollectionItem::query()->create([
            'title' => ['en' => 'Custom wide plank'],
            'description' => ['en' => 'Custom collection description'],
            'image_path' => 'images/collections/wide-planks.png',
            'layout_variant' => 'featured',
            'sort_order' => 10,
            'is_visible' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Custom collections');
        $response->assertSee('Open catalog');
        $response->assertSee('#custom-collections');
        $response->assertSee('Custom wide plank');
        $response->assertSee('Custom collection description');
    }
}
