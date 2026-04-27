<?php

namespace Tests\Feature;

use App\Models\HeaderLink;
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
        $response->assertSee('About Us');
        $response->assertSee('href="'.route('about').'"', false);
        $response->assertSee('Trade');
        $response->assertSee('href="'.route('trade').'"', false);
    }

    public function test_trade_page_is_accessible_from_public_route(): void
    {
        $response = $this->get(route('trade'));

        $response->assertOk();
        $response->assertSee('A Partner in Specification');
        $response->assertSee('A material');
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
}
