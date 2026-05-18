<?php

namespace Tests\Feature;

use App\Models\Collection;
use App\Models\CollectionGalleryItem;
use App\Models\CollectionPage;
use App\Models\CollectionPageGalleryItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CollectionCarouselAssetsTest extends TestCase
{
    use RefreshDatabase;

    public function test_collections_page_uses_optimized_default_collection_carousel_assets(): void
    {
        CollectionPage::query()->create([
            'meta_title' => ['en' => 'Collections'],
            'meta_description' => ['en' => 'Collections description'],
            'image_alt' => ['en' => 'Collections hero'],
            'hero_image_path' => 'images/collections/1800x2400_collection_luxury-wood-flooring-collections.webp',
            'hero_title' => ['en' => 'Collections'],
            'hero_body' => ['en' => 'Collections hero body'],
            'collections_cta_label' => ['en' => 'Open collections'],
            'collections_cta_url' => '#collections',
            'finish_headline_first' => ['en' => 'Curated'],
            'finish_headline_emphasis' => ['en' => 'finishes'],
            'finish_body' => ['en' => 'Finish body'],
            'specifications_eyebrow' => ['en' => 'Specs'],
            'is_visible' => true,
        ]);

        Collection::query()->create([
            'slug' => 'wide-planks',
            'title' => ['en' => 'Wide Planks'],
            'description' => ['en' => 'Wide plank description'],
            'image_path' => 'images/collections/wide-planks/1280x1000_card_feature_wideplanks_wide-plank-european-oak-flooring-florida.webp',
            'layout_variant' => 'featured',
            'sort_order' => 10,
            'is_visible' => true,
        ]);

        CollectionPageGalleryItem::query()->create([
            'collection_page_id' => 1,
            'image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_all_1_luxury-wood-flooring-collections.webp',
            'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_all_1_luxury-wood-flooring-collections.webp',
            'alt_text' => ['en' => 'Collections gallery image'],
            'sort_order' => 10,
            'is_visible' => true,
        ]);

        $response = $this->get(route('collections'));

        $response->assertOk();
        $response->assertSee('images/collections/page-gallery/1920x1000_carrousel_collections_all_1_luxury-wood-flooring-collections.webp');
        $response->assertSee('images/collections/page-gallery/900x900_carrousel_collections_all_1_luxury-wood-flooring-collections.webp');
        $response->assertDontSee('carrousel_home_', false);
    }

    public function test_collection_detail_page_uses_slug_specific_optimized_carousel_assets(): void
    {
        CollectionPage::query()->create([
            'meta_title' => ['en' => 'Collections'],
            'meta_description' => ['en' => 'Collections description'],
            'image_alt' => ['en' => 'Collections hero'],
            'hero_image_path' => 'images/collections/1800x2400_collection_luxury-wood-flooring-collections.webp',
            'hero_title' => ['en' => 'Collections'],
            'hero_body' => ['en' => 'Collections hero body'],
            'collections_cta_label' => ['en' => 'Open collections'],
            'collections_cta_url' => '#collections',
            'specifications_eyebrow' => ['en' => 'Specs'],
            'is_visible' => true,
        ]);

        $collection = Collection::query()->create([
            'slug' => 'wide-planks',
            'title' => ['en' => 'Wide Planks'],
            'description' => ['en' => 'Wide plank description'],
            'image_path' => 'images/collections/wide-planks/1280x1000_card_feature_wideplanks_wide-plank-european-oak-flooring-florida.webp',
            'hero_image_path' => 'images/collections/wide-planks/1920x1200_collection_luxury-wood-flooring-collections.webp',
            'hero_image_alt' => ['en' => 'Wide planks hero alt'],
            'layout_variant' => 'featured',
            'detail_eyebrow' => ['en' => '01 — Wide Planks'],
            'detail_headline' => ['en' => 'Wide headline'],
            'detail_body' => ['en' => 'Wide body'],
            'sort_order' => 10,
            'is_visible' => true,
        ]);

        CollectionGalleryItem::query()->create([
            'collection_id' => $collection->id,
            'image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_wideplanks_1_wide-plank-european-oak-flooring.webp',
            'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_wideplanks_1_wide-plank-european-oak-flooring.webp',
            'alt_text' => ['en' => 'Wide planks gallery image'],
            'sort_order' => 10,
            'is_visible' => true,
        ]);

        $response = $this->get(route('collections.show', ['collection' => $collection]));

        $response->assertOk();
        $response->assertSee('images/collections/page-gallery/1920x1000_carrousel_collections_wideplanks_1_wide-plank-european-oak-flooring.webp');
        $response->assertSee('images/collections/page-gallery/900x900_carrousel_collections_wideplanks_1_wide-plank-european-oak-flooring.webp');
    }
}
