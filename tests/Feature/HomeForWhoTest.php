<?php

namespace Tests\Feature;

use App\Models\HomeForWho;
use App\Models\HomeForWhoItem;
use Database\Seeders\HomeForWhoItemSeeder;
use Database\Seeders\HomeForWhoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeForWhoTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_uses_visible_for_who_content(): void
    {
        HomeForWho::query()->create([
            'headline' => ['en' => 'Custom for who headline'],
        ]);

        HomeForWhoItem::query()->create([
            'display_number' => '09',
            'title' => ['en' => 'Custom audience'],
            'body' => ['en' => 'Custom for who body.'],
            'bullets' => ['en' => ['Custom bullet', 'Another custom bullet']],
            'cta_label' => ['en' => 'Open custom trade'],
            'cta_url' => '#custom-for-who',
            'sort_order' => 10,
            'is_visible' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Custom for who headline');
        $response->assertSee('09');
        $response->assertSee('Custom audience');
        $response->assertSee('Custom for who body.');
        $response->assertSee('Custom bullet');
        $response->assertSee('Open custom trade');
        $response->assertSee('#custom-for-who');
    }

    public function test_home_uses_seeded_for_who_copy(): void
    {
        $this->seed([
            HomeForWhoSeeder::class,
            HomeForWhoItemSeeder::class,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('One system. Fully integrated.');
        $response->assertSee('The finish integrates into the material itself');
        $response->assertSee('Stable color and performance over time');
        $response->assertSee('Precision milling for tighter joints and minimal gaps');
        $response->assertSee('Controlled tone within each batch');
        $response->assertSee('How we work with
builders', false);
        $response->assertSee('whitespace-pre-line font-alt text-base uppercase', false);
    }
}
