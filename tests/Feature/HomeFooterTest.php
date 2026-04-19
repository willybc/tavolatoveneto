<?php

namespace Tests\Feature;

use App\Models\HomeFooterLink;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeFooterTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_uses_site_settings_and_visible_footer_links(): void
    {
        SiteSetting::query()->create([
            'seo_title' => ['en' => 'Custom title'],
            'seo_description' => ['en' => 'Custom description'],
            'contact_phone' => '+1 000-000-0000',
            'contact_email' => 'footer@example.com',
            'copyright' => ['en' => 'Custom copyright'],
        ]);

        HomeFooterLink::query()->create([
            'section' => 'collections',
            'label' => ['en' => 'Custom footer link'],
            'url' => '#custom-footer-link',
            'sort_order' => 10,
            'is_visible' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('+1 000-000-0000');
        $response->assertSee('footer@example.com');
        $response->assertSee('Custom copyright');
        $response->assertSee('Custom footer link');
        $response->assertSee('#custom-footer-link');
    }
}
