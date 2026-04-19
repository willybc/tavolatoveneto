<?php

namespace Tests\Feature;

use Tests\TestCase;

class SeoTest extends TestCase
{
    public function test_robots_allows_crawling_and_points_to_sitemap(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $response->assertSee('User-agent: *', false);
        $response->assertSee('Allow: /', false);
        $response->assertSee('Sitemap: '.url('/sitemap.xml'), false);
    }

    public function test_sitemap_lists_home_with_locale_alternates(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee('<urlset', false);
        $response->assertSee('<loc>'.route('home').'</loc>', false);
        $response->assertSee('hreflang="en"', false);
        $response->assertSee('href="'.route('home').'"', false);
        $response->assertSee('hreflang="it"', false);
        $response->assertSee('href="'.route('localized.home', ['locale' => 'it']).'"', false);
        $response->assertSee('hreflang="ru"', false);
        $response->assertSee('href="'.route('localized.home', ['locale' => 'ru']).'"', false);
        $response->assertSee('hreflang="x-default"', false);
        $response->assertSee('<changefreq>weekly</changefreq>', false);
        $response->assertSee('<priority>1.0</priority>', false);
    }
}
