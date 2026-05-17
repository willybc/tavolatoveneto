<?php

namespace Tests\Feature;

use Database\Seeders\SiteSettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicMetadataAssetsTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_renders_favicon_links_and_default_og_image(): void
    {
        $this->seed(SiteSettingSeeder::class);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('href="/favicon.ico"', false);
        $response->assertSee('href="/favicon-16x16.png"', false);
        $response->assertSee('href="/favicon-32x32.png"', false);
        $response->assertSee('href="/apple-touch-icon.png"', false);
        $response->assertSee('href="/android-chrome-192x192.png"', false);
        $response->assertSee('href="/android-chrome-512x512.png"', false);
        $response->assertSee('content="'.asset('images/og/OA 1200x630_01.png').'"', false);
    }
}
