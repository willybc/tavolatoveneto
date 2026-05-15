<?php

namespace Tests\Feature;

use App\Models\HomeGalleryItem;
use Database\Seeders\HomeGalleryItemSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeGalleryTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_uses_visible_gallery_content(): void
    {
        HomeGalleryItem::query()->create([
            'image_path' => 'images/gallery/kitchen.png',
            'alt_text' => ['en' => 'Custom featured gallery image'],
            'layout_variant' => 'featured',
            'image_position' => 'object-center',
            'sort_order' => 10,
            'is_visible' => true,
        ]);

        HomeGalleryItem::query()->create([
            'image_path' => 'images/gallery/dining.png',
            'alt_text' => ['en' => 'Custom standard gallery image'],
            'layout_variant' => 'standard',
            'image_position' => 'object-center',
            'sort_order' => 20,
            'is_visible' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Custom featured gallery image');
        $response->assertSee('Custom standard gallery image');
    }

    public function test_home_uses_seeded_gallery_images_and_crops(): void
    {
        $this->seed(HomeGalleryItemSeeder::class);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('images/gallery/kitchen.png');
        $response->assertSee('images/gallery/dining.png');
        $response->assertSee('images/gallery/stairs.png');
        $response->assertSee('images/gallery/wall.png');
        $response->assertSee('h-[135.16%] w-[112.5%] left-0 top-[-19.41%] object-cover', false);
        $response->assertSee('h-[169.88%] w-[106.36%] left-[-2.54%] top-[-40.02%] object-cover', false);
    }
}
