<?php

namespace Tests\Feature;

use App\Models\HomeTradeAccess;
use Database\Seeders\HomeTradeAccessSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTradeAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_uses_trade_access_content(): void
    {
        HomeTradeAccess::query()->create([
            'eyebrow' => ['en' => 'Custom trade access'],
            'headline_prefix' => ['en' => 'Built for '],
            'headline_emphasis' => ['en' => 'professionals'],
            'headline_suffix' => ['en' => '.'],
            'body' => ['en' => 'Custom trade access body for administrable content.'],
            'items' => ['en' => ['Custom trade item', 'Another custom trade item']],
            'cta_label' => ['en' => 'Open trade form'],
            'cta_url' => '#custom-trade',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Custom trade access');
        $response->assertSee('Built for ');
        $response->assertSee('professionals');
        $response->assertSee('Custom trade access body for administrable content.');
        $response->assertSee('Custom trade item');
        $response->assertSee('Open trade form');
        $response->assertSee('#custom-trade');
    }

    public function test_home_uses_seeded_trade_access_copy(): void
    {
        $this->seed(HomeTradeAccessSeeder::class);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Trade access');
        $response->assertSee('specify');
        $response->assertSee('—not shop.');
        $response->assertSee('Every project is approached with a focus on control');
        $response->assertSee('10–12 week production timeline');
        $response->assertSee('Request trade access');
    }
}
