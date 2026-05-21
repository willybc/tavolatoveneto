<?php

namespace Tests\Feature;

use App\Models\Collection;
use App\Models\CollectionDetailSpecification;
use App\Models\CollectionFinish;
use App\Models\CollectionGalleryItem;
use App\Models\CollectionPage;
use App\Models\CollectionSpecificationItem;
use App\Models\HeaderLink;
use App\Models\HomePhrase;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HeaderTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_uses_about_us_fallback_link_when_no_header_links_exist(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Collections');
        $response->assertSee('href="'.route('collections').'"', false);
        $response->assertSee('About Us');
        $response->assertSee('href="'.route('about').'"', false);
        $response->assertSee('Trade');
        $response->assertSee('href="'.route('trade').'"', false);
    }

    public function test_home_uses_site_settings_logo_and_visible_header_links(): void
    {
        SiteSetting::query()->create([
            'seo_title' => ['en' => 'Custom title'],
            'seo_description' => ['en' => 'Custom description'],
            'copyright' => ['en' => 'Custom copyright'],
            'logo_path' => 'images/custom-logo.svg',
        ]);

        HeaderLink::query()->create([
            'position' => 'left',
            'label' => ['en' => 'Custom left link'],
            'url' => '#custom-left',
            'sort_order' => 10,
            'is_visible' => true,
        ]);

        HeaderLink::query()->create([
            'position' => 'right',
            'label' => ['en' => 'Custom right link'],
            'url' => '#custom-right',
            'sort_order' => 10,
            'is_visible' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('images/custom-logo.svg');
        $response->assertSee('Custom left link');
        $response->assertSee('#custom-left');
        $response->assertSee('Custom right link');
        $response->assertSee('#custom-right');
    }

    public function test_home_hides_invisible_phrase_sections(): void
    {
        HomePhrase::query()->create([
            'placement' => 'intro',
            'start_text' => ['en' => 'Managed intro start'],
            'highlight_text' => ['en' => 'Managed intro highlight'],
            'end_text' => ['en' => 'Managed intro end'],
            'sort_order' => 10,
            'is_visible' => false,
        ]);

        HomePhrase::query()->create([
            'placement' => 'closing',
            'eyebrow' => ['en' => 'Managed closing eyebrow'],
            'highlight_text' => ['en' => 'Managed closing highlight'],
            'headline_first' => ['en' => 'Managed closing headline'],
            'sort_order' => 20,
            'is_visible' => false,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertDontSee('Managed intro highlight');
        $response->assertDontSee('Managed closing highlight');
        $response->assertDontSee('We focus on how materials age');
        $response->assertDontSee('A wood floor');
    }

    public function test_collections_page_returns_not_found_without_admin_content(): void
    {
        $response = $this->get(route('collections'));

        $response->assertNotFound();
    }

    public function test_collections_page_uses_admin_content_when_available(): void
    {
        $collectionPage = CollectionPage::query()->create([
            'meta_title' => ['en' => 'Managed collections title'],
            'meta_description' => ['en' => 'Managed collections description'],
            'image_alt' => ['en' => 'Managed hero image alt'],
            'hero_image_path' => 'images/collections/1800x2400_collection_luxury-wood-flooring-collections.webp',
            'hero_title' => ['en' => 'Managed Collections'],
            'hero_body' => ['en' => 'Managed hero body'],
            'story_headline' => ['en' => "Managed story\nheadline"],
            'story_paragraph_one' => ['en' => 'Managed story paragraph one'],
            'story_paragraph_two' => ['en' => 'Managed story paragraph two'],
            'collections_eyebrow' => ['en' => 'Managed eyebrow'],
            'collections_cta_label' => ['en' => 'Managed catalog CTA'],
            'collections_cta_url' => '#managed-catalog',
            'finish_eyebrow' => ['en' => 'Managed finish eyebrow'],
            'finish_headline_first' => ['en' => 'Managed finish first'],
            'finish_headline_emphasis' => ['en' => 'Managed finish emphasis'],
            'finish_headline_rest' => ['en' => 'Managed finish rest'],
            'finish_body' => ['en' => 'Managed finish body'],
            'finish_cta_label' => ['en' => 'Managed samples CTA'],
            'finish_cta_url' => '#managed-samples',
            'specifications_eyebrow' => ['en' => 'Managed specifications'],
            'is_visible' => true,
        ]);

        CollectionSpecificationItem::query()->create([
            'collection_page_id' => $collectionPage->id,
            'label' => ['en' => 'Managed spec label'],
            'value' => ['en' => 'Managed spec value'],
            'sort_order' => 10,
            'is_visible' => true,
        ]);

        $collection = Collection::query()->create([
            'slug' => 'managed-item',
            'title' => ['en' => 'Managed item'],
            'description' => ['en' => 'Managed item description'],
            'image_path' => 'images/collections/1280x1000_card_feature_wideplanks_wide-plank-european-oak-flooring-florida.webp',
            'layout_variant' => 'featured',
            'sort_order' => 10,
            'is_visible' => true,
        ]);

        $response = $this->get(route('collections'));

        $response->assertOk();
        $response->assertSee('Managed Collections');
        $response->assertSee('All collections');
        $response->assertSee('Managed story paragraph one');
        $response->assertSee('Managed finish first');
        $response->assertSee('Managed item');
        $response->assertSee('Managed spec value');
        $response->assertSee('#managed-catalog');
        $response->assertSee('href="'.route('collections.show', ['collection' => $collection]).'"', false);
        $response->assertSee('grid gap-10 lg:grid-cols-[593px_560px] lg:items-end lg:justify-between', false);
        $response->assertSee('font-alt text-[22px] leading-[1.7] sm:text-[25px] sm:leading-[2]', false);
        $response->assertSee('flex min-w-0 flex-col gap-20 px-6 py-20 md:px-12 lg:min-h-[1092px] lg:pl-[80px] lg:pr-0 lg:py-[150px]', false);
        $response->assertSee('flex flex-col gap-[25px]', false);
        $response->assertSee('h-px w-full bg-surface-tertiary/20', false);
        $response->assertSee('py-5 font-alt text-base uppercase leading-normal tracking-[0.15em]', false);
        $response->assertSee('text-surface-dark transition-colors duration-200 hover:bg-surface-dark/8 active:bg-surface-dark/14 focus-visible:bg-surface-dark/14 focus-visible:outline-none', false);
        $response->assertDontSee('%22');
    }

    public function test_collection_detail_page_uses_collection_specific_content(): void
    {
        CollectionPage::query()->create([
            'meta_title' => ['en' => 'Managed collections title'],
            'meta_description' => ['en' => 'Managed collections description'],
            'image_alt' => ['en' => 'Managed hero image alt'],
            'hero_image_path' => 'images/collections/1800x2400_collection_luxury-wood-flooring-collections.webp',
            'hero_title' => ['en' => "Managed hero\nheadline"],
            'hero_body' => ['en' => 'Managed hero body'],
            'collections_cta_label' => ['en' => 'Managed hero CTA'],
            'collections_cta_url' => '#managed-hero',
            'specifications_eyebrow' => ['en' => 'Managed specifications'],
            'is_visible' => true,
        ]);

        $collection = Collection::query()->create([
            'slug' => 'wide-planks',
            'title' => ['en' => 'Wide Planks'],
            'description' => ['en' => 'Managed detail description'],
            'image_path' => 'images/collections/1280x1000_card_feature_wideplanks_wide-plank-european-oak-flooring-florida.webp',
            'hero_image_path' => 'images/collections/wide-planks/1920x1200_collection_luxury-wood-flooring-collections.webp',
            'hero_image_alt' => ['en' => 'Managed collection hero alt'],
            'layout_variant' => 'featured',
            'detail_eyebrow' => ['en' => '01 — Wide Planks'],
            'detail_headline' => ['en' => "Extended format.\nUninterrupted surfaces."],
            'detail_body' => ['en' => 'Managed detail body'],
            'detail_cta_label' => ['en' => 'Managed samples CTA'],
            'detail_cta_url' => '#managed-samples',
            'finishes_headline' => ['en' => 'Managed finishes'],
            'finishes_body' => ['en' => 'Managed finishes body'],
            'quote_image_path' => 'images/collections/1280x1000_card_feature_wideplanks_wide-plank-european-oak-flooring-florida.webp',
            'quote_text' => ['en' => 'Managed quote'],
            'quote_context' => ['en' => 'Managed quote context'],
            'quote_details' => ['en' => 'Managed quote details'],
            'sort_order' => 10,
            'is_visible' => true,
        ]);

        CollectionDetailSpecification::query()->create([
            'collection_id' => $collection->id,
            'label' => ['en' => 'Managed construction'],
            'value' => ['en' => 'Managed construction value'],
            'sort_order' => 10,
            'is_visible' => true,
        ]);

        CollectionGalleryItem::query()->create([
            'collection_id' => $collection->id,
            'image_path' => 'images/gallery/900x900_carrousel_collections_wideplanks_3_italian-crafted-wood-flooring.webp',
            'alt_text' => ['en' => 'Managed gallery image'],
            'sort_order' => 10,
            'is_visible' => true,
        ]);

        CollectionFinish::query()->create([
            'collection_id' => $collection->id,
            'name' => ['en' => 'Managed finish'],
            'subtitle' => ['en' => 'Managed finish subtitle'],
            'description' => ['en' => 'Managed finish description'],
            'image_path' => 'images/collections/1280x1000_card_feature_wideplanks_wide-plank-european-oak-flooring-florida.webp',
            'sort_order' => 10,
            'is_visible' => true,
        ]);

        $response = $this->get(route('collections.show', ['collection' => $collection]));

        $response->assertOk();
        $response->assertSee('images/collections/wide-planks/1920x1200_collection_luxury-wood-flooring-collections.webp');
        $response->assertSee('Managed collection hero alt');
        $response->assertSee('01 — Wide Planks');
        $response->assertSee('Managed detail body');
        $response->assertSee('Managed construction value');
        $response->assertSee('Managed finishes');
        $response->assertSee('Managed quote');
        $response->assertSee('href="'.route('collections.show', ['collection' => $collection]).'"', false);
    }
}
