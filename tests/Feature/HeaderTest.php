<?php

namespace Tests\Feature;

use App\Models\CollectionPage;
use App\Models\CollectionPageItem;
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
            'hero_image_path' => 'images/collections/hero.png',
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

        CollectionPageItem::query()->create([
            'title' => ['en' => 'Managed item'],
            'description' => ['en' => 'Managed item description'],
            'image_path' => 'images/collections/wide-planks.png',
            'layout_variant' => 'featured',
            'sort_order' => 10,
            'is_visible' => true,
        ]);

        $response = $this->get(route('collections'));

        $response->assertOk();
        $response->assertSee('Managed Collections');
        $response->assertSee('Managed item');
        $response->assertSee('Managed spec value');
        $response->assertSee('#managed-catalog');
    }
}
