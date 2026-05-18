<?php

namespace Tests\Feature;

use App\Models\HomeHero;
use Database\Seeders\HomeHeroSeeder;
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
            'image_path' => 'images/home/1920x1200_home_naturally-dried-wood-flooring-naples.webp',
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

    public function test_seeded_home_hero_matches_current_design_copy(): void
    {
        $this->seed(HomeHeroSeeder::class);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Crafted in Italy');
        $response->assertSee('Engineered to');
        $response->assertSee('age');
        $response->assertSee('beautifully');
        $response->assertSee('Naturally dried finishes — not UV-cured.');
        $response->assertSee('Designed to perform beautifully over time.');
        $response->assertSee('images/home/1920x1200_home_naturally-dried-wood-flooring-naples.webp');
    }
}
