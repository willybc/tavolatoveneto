<?php

namespace Tests\Feature;

use App\Models\Collection;
use App\Models\HomeCollection;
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

        $collection = Collection::query()->create([
            'slug' => 'custom-wide-plank',
            'title' => ['en' => 'Custom wide plank'],
            'description' => ['en' => 'Custom collection description'],
            'image_path' => 'images/collections/1280x1000_card_feature_wideplanks_wide-plank-european-oak-flooring-florida.webp',
            'layout_variant' => 'featured',
            'sort_order' => 10,
            'show_on_home' => true,
            'home_sort_order' => 10,
            'is_visible' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Custom collections');
        $response->assertSee('Open catalog');
        $response->assertSee('#custom-collections');
        $response->assertSee('Custom wide plank');
        $response->assertSee('Custom collection description');
        $response->assertSee('href="'.route('collections.show', ['collection' => $collection]).'"', false);
    }

    public function test_home_limits_collection_cards_to_first_three_home_items(): void
    {
        HomeCollection::query()->create([
            'eyebrow' => ['en' => 'Collections'],
            'cta_label' => ['en' => 'Explore catalog'],
            'cta_url' => '/collections',
        ]);

        foreach (range(1, 4) as $position) {
            Collection::query()->create([
                'slug' => "home-collection-{$position}",
                'title' => ['en' => "Home collection {$position}"],
                'description' => ['en' => "Home collection description {$position}"],
                'image_path' => 'images/collections/1280x1000_card_feature_wideplanks_wide-plank-european-oak-flooring-florida.webp',
                'layout_variant' => $position === 1 ? 'featured' : 'standard',
                'sort_order' => $position * 10,
                'show_on_home' => true,
                'home_sort_order' => $position * 10,
                'is_visible' => true,
            ]);
        }

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Home collection 1');
        $response->assertSee('Home collection 2');
        $response->assertSee('Home collection 3');
        $response->assertDontSee('Home collection 4');
    }
}
