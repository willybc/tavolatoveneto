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
            'image_path' => 'images/collections/wide-planks.png',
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
            'image_path' => 'images/collections/white-oak-series.png',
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
            'image_path' => 'images/collections/geometric-inlays.png',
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
            'image_path' => 'images/collections/stairs-treads.png',
            'layout_variant' => 'standard',
            'sort_order' => 40,
            'show_in_footer' => true,
            'footer_sort_order' => 40,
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
        ]);
        $response->assertSee('href="'.route('collections.show', ['collection' => $widePlanks]).'"', false);
        $response->assertSee('href="'.route('collections.show', ['collection' => $whiteOak]).'"', false);
        $response->assertSee('href="'.route('collections.show', ['collection' => $geometricInlays]).'"', false);
        $response->assertSee('href="'.route('collections.show', ['collection' => $stairsTreads]).'"', false);
        $response->assertDontSee('Do Not Footer');
    }
}
