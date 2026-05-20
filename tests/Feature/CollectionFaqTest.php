<?php

namespace Tests\Feature;

use App\Models\Collection;
use App\Models\CollectionFaqItem;
use App\Models\CollectionPage;
use App\Models\CollectionPageFaqItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CollectionFaqTest extends TestCase
{
    use RefreshDatabase;

    public function test_collections_page_renders_general_faq_section(): void
    {
        CollectionPage::query()->create([
            'meta_title' => ['en' => 'Collections'],
            'meta_description' => ['en' => 'Collections description'],
            'image_alt' => ['en' => 'Collections hero'],
            'hero_image_path' => 'images/collections/1800x2400_collection_luxury-wood-flooring-collections.webp',
            'hero_title' => ['en' => 'Collections'],
            'hero_body' => ['en' => 'Collections hero body'],
            'finish_headline_first' => ['en' => 'One batch.'],
            'finish_headline_emphasis' => ['en' => 'Every surface.'],
            'finish_body' => ['en' => 'Finish body'],
            'specifications_eyebrow' => ['en' => 'Specification data'],
            'faq_heading' => ['en' => 'Questions About the Material'],
            'is_visible' => true,
        ]);

        CollectionPageFaqItem::query()->create([
            'collection_page_id' => 1,
            'question' => ['en' => 'Why is producing each project from the same batch important?'],
            'answer' => ['en' => 'Because continuity matters across connected surfaces.'],
            'sort_order' => 10,
            'is_visible' => true,
        ]);

        $response = $this->get(route('collections'));

        $response->assertOk();
        $response->assertSee('Questions About the Material');
        $response->assertSee('Why is producing each project from the same batch important?');
        $response->assertSee('Because continuity matters across connected surfaces.');
    }

    public function test_collection_detail_page_renders_collection_specific_faq_section(): void
    {
        CollectionPage::query()->create([
            'meta_title' => ['en' => 'Collections'],
            'meta_description' => ['en' => 'Collections description'],
            'image_alt' => ['en' => 'Collections hero'],
            'hero_image_path' => 'images/collections/1800x2400_collection_luxury-wood-flooring-collections.webp',
            'hero_title' => ['en' => 'Collections'],
            'hero_body' => ['en' => 'Collections hero body'],
            'specifications_eyebrow' => ['en' => 'Specification data'],
            'is_visible' => true,
        ]);

        $collection = Collection::query()->create([
            'slug' => 'wall-panels',
            'title' => ['en' => 'Wall Panels'],
            'description' => ['en' => 'Wall panels description'],
            'image_path' => 'images/collections/900x900_card_feature_wallpanel_european-oak-wall-paneling.webp',
            'hero_image_path' => 'images/collections/wall-panels/1920x1200_collection_wall-panels.webp',
            'hero_image_alt' => ['en' => 'Wall panels hero'],
            'layout_variant' => 'standard',
            'detail_eyebrow' => ['en' => '02 — Wall Panels'],
            'detail_headline' => ['en' => "Wall\nPanels"],
            'detail_body' => ['en' => 'Wall panel body'],
            'quote_text' => ['en' => 'Quote text'],
            'quote_context' => ['en' => 'Quote context'],
            'quote_details' => ['en' => 'Quote details'],
            'faq_heading' => ['en' => 'Questions About Wall Panels'],
            'sort_order' => 10,
            'is_visible' => true,
        ]);

        CollectionFaqItem::query()->create([
            'collection_id' => $collection->id,
            'question' => ['en' => 'Can wall panels be coordinated with flooring?'],
            'answer' => ['en' => 'Yes. They can be matched in tone and finish with the floor.'],
            'sort_order' => 10,
            'is_visible' => true,
        ]);

        $response = $this->get(route('collections.show', ['collection' => $collection]));

        $response->assertOk();
        $response->assertSee('Questions About Wall Panels');
        $response->assertSee('Can wall panels be coordinated with flooring?');
        $response->assertSee('Yes. They can be matched in tone and finish with the floor.');
    }

    public function test_collections_page_hides_general_faq_section_without_visible_faq_items(): void
    {
        CollectionPage::query()->create([
            'meta_title' => ['en' => 'Collections'],
            'meta_description' => ['en' => 'Collections description'],
            'image_alt' => ['en' => 'Collections hero'],
            'hero_image_path' => 'images/collections/1800x2400_collection_luxury-wood-flooring-collections.webp',
            'hero_title' => ['en' => 'Collections'],
            'hero_body' => ['en' => 'Collections hero body'],
            'finish_headline_first' => ['en' => 'One batch.'],
            'finish_headline_emphasis' => ['en' => 'Every surface.'],
            'finish_body' => ['en' => 'Finish body'],
            'specifications_eyebrow' => ['en' => 'Specification data'],
            'faq_heading' => ['en' => 'Questions About the Material'],
            'is_visible' => true,
        ]);

        $response = $this->get(route('collections'));

        $response->assertOk();
        $response->assertDontSee('Questions About the Material');
    }

    public function test_collection_detail_page_hides_collection_faq_section_without_visible_faq_items(): void
    {
        CollectionPage::query()->create([
            'meta_title' => ['en' => 'Collections'],
            'meta_description' => ['en' => 'Collections description'],
            'image_alt' => ['en' => 'Collections hero'],
            'hero_image_path' => 'images/collections/1800x2400_collection_luxury-wood-flooring-collections.webp',
            'hero_title' => ['en' => 'Collections'],
            'hero_body' => ['en' => 'Collections hero body'],
            'specifications_eyebrow' => ['en' => 'Specification data'],
            'is_visible' => true,
        ]);

        $collection = Collection::query()->create([
            'slug' => 'wall-panels',
            'title' => ['en' => 'Wall Panels'],
            'description' => ['en' => 'Wall panels description'],
            'image_path' => 'images/collections/900x900_card_feature_wallpanel_european-oak-wall-paneling.webp',
            'hero_image_path' => 'images/collections/wall-panels/1920x1200_collection_wall-panels.webp',
            'hero_image_alt' => ['en' => 'Wall panels hero'],
            'layout_variant' => 'standard',
            'detail_eyebrow' => ['en' => '02 — Wall Panels'],
            'detail_headline' => ['en' => "Wall\nPanels"],
            'detail_body' => ['en' => 'Wall panel body'],
            'quote_text' => ['en' => 'Quote text'],
            'quote_context' => ['en' => 'Quote context'],
            'quote_details' => ['en' => 'Quote details'],
            'faq_heading' => ['en' => 'Questions About Wall Panels'],
            'sort_order' => 10,
            'is_visible' => true,
        ]);

        $response = $this->get(route('collections.show', ['collection' => $collection]));

        $response->assertOk();
        $response->assertDontSee('Questions About Wall Panels');
    }
}
