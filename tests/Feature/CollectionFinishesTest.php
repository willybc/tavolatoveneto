<?php

namespace Tests\Feature;

use Database\Seeders\CollectionFinishSeeder;
use Database\Seeders\CollectionPageSeeder;
use Database\Seeders\CollectionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CollectionFinishesTest extends TestCase
{
    use RefreshDatabase;

    public function test_wide_planks_uses_updated_seeded_finish_cards(): void
    {
        $this->seed([
            CollectionPageSeeder::class,
            CollectionSeeder::class,
            CollectionFinishSeeder::class,
        ]);

        $response = $this->get(route('collections.show', ['collection' => 'wide-planks']));

        $response->assertOk();
        $response->assertSee('The Natural');
        $response->assertSee('Lights');
        $response->assertSee('Architectural');
        $response->assertSee('Browns');
        $response->assertSee('The Smoked');
        $response->assertSee('Darks');
        $response->assertSee('700x600_card_normal_naturallight_european-oak-flooring.webp');
        $response->assertSee('700x600_card_normal_smokeddark_luxury-wood-flooring-naples.webp');
    }
}
