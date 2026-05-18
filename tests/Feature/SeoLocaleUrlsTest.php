<?php

namespace Tests\Feature;

use Tests\TestCase;

class SeoLocaleUrlsTest extends TestCase
{
    public function test_home_renders_locale_aware_canonical_and_hreflang_links(): void
    {
        $response = $this->get('/?locale=it');

        $response->assertOk();
        $response->assertSee('<link rel="canonical" href="'.route('home', ['locale' => 'it']).'">', false);
        $response->assertSee('<link rel="alternate" hreflang="en" href="'.route('home').'">', false);
        $response->assertSee('<link rel="alternate" hreflang="it" href="'.route('home', ['locale' => 'it']).'">', false);
        $response->assertSee('<link rel="alternate" hreflang="ru" href="'.route('home', ['locale' => 'ru']).'">', false);
        $response->assertSee('<link rel="alternate" hreflang="x-default" href="'.route('home').'">', false);
    }
}
