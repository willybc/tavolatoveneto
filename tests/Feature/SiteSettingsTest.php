<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_uses_site_settings_for_seo_metadata(): void
    {
        SiteSetting::query()->create([
            'seo_title' => [
                'en' => 'Custom English Title',
                'it' => 'Titolo Italiano',
                'ru' => 'Русский заголовок',
            ],
            'seo_description' => [
                'en' => 'Custom English description for search engines.',
                'it' => 'Descrizione italiana per i motori di ricerca.',
                'ru' => 'Русское описание для поисковых систем.',
            ],
            'contact_phone' => '+1 111-222-3333',
            'contact_email' => 'trade@example.com',
            'og_image' => 'images/home/1920x1200_home_naturally-dried-wood-flooring-naples.webp',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('<title>Custom English Title</title>', false);
        $response->assertSee('Custom English description for search engines.', false);
        $response->assertSee('trade@example.com');
        $response->assertSee('+1 111-222-3333');
    }
}
