<?php

namespace Tests\Feature;

use Database\Seeders\AboutCertificationItemSeeder;
use Database\Seeders\AboutCertificationSeeder;
use Database\Seeders\AboutHeroSeeder;
use Database\Seeders\AboutProcessItemSeeder;
use Database\Seeders\AboutProcessSeeder;
use Database\Seeders\AboutQuoteSeeder;
use Database\Seeders\AboutStoryParagraphSeeder;
use Database\Seeders\AboutStorySeeder;
use Database\Seeders\AboutSystemItemSeeder;
use Database\Seeders\AboutSystemSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_page_is_accessible_from_its_named_route(): void
    {
        $this->seedAboutPage();

        $response = $this->get(route('about'));

        $response->assertOk();
        $response->assertSee('The');
        $response->assertSee('Architecture');
        $response->assertSee('of Wood.');
        $response->assertSee('Wood surfaces specified for refined residential interiors. Crafted in Italy.');
        $response->assertSee('images/about/1920x1200_about_us_italian-crafted-european-oak-flooring.webp');
        $response->assertSee('Our story');
        $response->assertSee('A material');
        $response->assertSee('that performs');
        $response->assertSee('Most wood floors are designed for installation day.');
        $response->assertSee('Tavolato Veneto was built around a different standard: long-term material performance.');
    }

    public function test_about_page_header_links_collections_page_and_keeps_about_link_local(): void
    {
        $this->seedAboutPage();

        $response = $this->get(route('about'));

        $response->assertOk();
        $response->assertSee('href="'.route('collections').'"', false);
        $response->assertSee('href="'.route('about').'"', false);
    }

    private function seedAboutPage(): void
    {
        $this->seed([
            AboutHeroSeeder::class,
            AboutStorySeeder::class,
            AboutStoryParagraphSeeder::class,
            AboutQuoteSeeder::class,
            AboutSystemSeeder::class,
            AboutSystemItemSeeder::class,
            AboutProcessSeeder::class,
            AboutProcessItemSeeder::class,
            AboutCertificationSeeder::class,
            AboutCertificationItemSeeder::class,
        ]);
    }
}
