<?php

namespace Tests\Feature;

use App\Models\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FooterTest extends TestCase
{
    use RefreshDatabase;

    public function test_footer_collections_come_from_visible_footer_collections(): void
    {
        $widePlanks = Collection::query()->create([
            'slug' => 'wide-planks',
            'title' => ['en' => 'Wide Planks'],
            'description' => ['en' => 'Wide description'],
            'image_path' => 'images/collections/1280x1000_card_feature_wideplanks_wide-plank-european-oak-flooring-florida.webp',
            'layout_variant' => 'featured',
            'sort_order' => 10,
            'show_in_footer' => true,
            'footer_sort_order' => 10,
            'is_visible' => true,
        ]);

        $whiteOak = Collection::query()->create([
            'slug' => 'white-oak-series',
            'title' => ['en' => 'White Oak Series'],
            'description' => ['en' => 'White oak description'],
            'image_path' => 'images/collections/900x900_card_feature_whiteoakseries_luxury-white-oak-flooring.webp',
            'layout_variant' => 'standard',
            'sort_order' => 50,
            'show_in_footer' => true,
            'footer_sort_order' => 20,
            'is_visible' => true,
        ]);

        $geometricInlays = Collection::query()->create([
            'slug' => 'geometric-inlays',
            'title' => ['en' => 'Geometric Inlays'],
            'description' => ['en' => 'Geometric description'],
            'image_path' => 'images/collections/900x900_card_feature_geometric_custom-architectural-wood-surfaces.webp',
            'layout_variant' => 'standard',
            'sort_order' => 60,
            'show_in_footer' => true,
            'footer_sort_order' => 30,
            'is_visible' => true,
        ]);

        $stairsTreads = Collection::query()->create([
            'slug' => 'stairs-treads',
            'title' => ['en' => 'Stairs & Treads'],
            'description' => ['en' => 'Stairs description'],
            'image_path' => 'images/collections/900x900_card_feature_stairs_continuous-wood-stairs-and-flooring.webp',
            'layout_variant' => 'standard',
            'sort_order' => 40,
            'show_in_footer' => true,
            'footer_sort_order' => 40,
            'is_visible' => true,
        ]);

        $wallPanels = Collection::query()->create([
            'slug' => 'wall-panels',
            'title' => ['en' => 'Wall Panels'],
            'description' => ['en' => 'Wall panels description'],
            'image_path' => 'images/collections/900x900_card_feature_wallpanel_european-oak-wall-paneling.webp',
            'layout_variant' => 'standard',
            'sort_order' => 30,
            'show_in_footer' => true,
            'footer_sort_order' => 50,
            'is_visible' => true,
        ]);

        $parquetPatterns = Collection::query()->create([
            'slug' => 'parquet-patterns',
            'title' => ['en' => 'Parquet & Patterns'],
            'description' => ['en' => 'Parquet description'],
            'image_path' => 'images/collections/900x900_card_feature_parquet_italian-parquet-flooring.webp',
            'layout_variant' => 'standard',
            'sort_order' => 20,
            'show_in_footer' => true,
            'footer_sort_order' => 60,
            'is_visible' => true,
        ]);

        Collection::query()->create([
            'slug' => 'footer-overflow',
            'title' => ['en' => 'Footer Overflow'],
            'description' => ['en' => 'Footer overflow description'],
            'image_path' => 'images/collections/footer-overflow.png',
            'layout_variant' => 'standard',
            'sort_order' => 70,
            'show_in_footer' => true,
            'footer_sort_order' => 70,
            'is_visible' => true,
        ]);

        Collection::query()->create([
            'slug' => 'not-footer',
            'title' => ['en' => 'Do Not Footer'],
            'description' => ['en' => 'Hidden footer description'],
            'image_path' => 'images/collections/not-footer.png',
            'layout_variant' => 'standard',
            'sort_order' => 20,
            'show_in_footer' => false,
            'footer_sort_order' => null,
            'is_visible' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSeeInOrder([
            'Wide Planks',
            'White Oak Series',
            'Geometric Inlays',
            'Stairs & Treads',
            'Wall Panels',
            'Parquet & Patterns',
        ]);
        $response->assertSee('href="'.route('collections.show', ['collection' => $widePlanks]).'"', false);
        $response->assertSee('href="'.route('collections.show', ['collection' => $whiteOak]).'"', false);
        $response->assertSee('href="'.route('collections.show', ['collection' => $geometricInlays]).'"', false);
        $response->assertSee('href="'.route('collections.show', ['collection' => $stairsTreads]).'"', false);
        $response->assertSee('href="'.route('collections.show', ['collection' => $wallPanels]).'"', false);
        $response->assertSee('href="'.route('collections.show', ['collection' => $parquetPatterns]).'"', false);
        $response->assertSee('class="group relative pb-1"', false);
        $response->assertSee('h-[3px] w-full bg-accent-soft/70 opacity-0 transition-opacity duration-200 group-hover:opacity-100', false);
        $response->assertDontSee('Footer Overflow');
        $response->assertDontSee('Do Not Footer');
    }
}
