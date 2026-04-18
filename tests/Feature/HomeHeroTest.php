<?php

namespace Tests\Feature;

use App\Models\HomeHero;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeHeroTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_uses_visible_home_hero_content(): void
    {
        HomeHero::query()->create([
            'eyebrow' => ['en' => 'Custom eyebrow'],
            'headline_prefix' => ['en' => 'Made to '],
            'headline_emphasis' => ['en' => 'last'],
            'headline_suffix' => ['en' => 'longer'],
            'body' => ['en' => 'Custom hero body for the administrable section.'],
            'cta_label' => ['en' => 'Open trade form'],
            'cta_url' => '#custom-trade',
            'image_path' => 'images/home/hero.png',
            'is_visible' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Custom eyebrow');
        $response->assertSee('Made to ');
        $response->assertSee('last');
        $response->assertSee('longer');
        $response->assertSee('Custom hero body for the administrable section.');
        $response->assertSee('Open trade form');
        $response->assertSee('#custom-trade');
    }
}
