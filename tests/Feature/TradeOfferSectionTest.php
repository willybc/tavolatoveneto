<?php

namespace Tests\Feature;

use App\Models\TradeAccess;
use App\Models\TradeOfferItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TradeOfferSectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_trade_offer_section_does_not_render_a_top_border_on_the_first_item(): void
    {
        TradeAccess::query()->create([
            'eyebrow' => ['en' => 'Trade access'],
            'headline_prefix' => ['en' => 'Request '],
            'headline_emphasis' => ['en' => 'trade'],
            'headline_suffix' => ['en' => ' access'],
            'paragraph_one' => ['en' => 'Paragraph one'],
            'paragraph_two' => ['en' => 'Paragraph two'],
            'offer_eyebrow' => ['en' => 'What we offer'],
            'is_visible' => true,
        ]);

        TradeOfferItem::query()->create([
            'title' => ['en' => 'First offer'],
            'body' => ['en' => 'First offer body'],
            'sort_order' => 10,
            'is_visible' => true,
        ]);

        TradeOfferItem::query()->create([
            'title' => ['en' => 'Second offer'],
            'body' => ['en' => 'Second offer body'],
            'sort_order' => 20,
            'is_visible' => true,
        ]);

        $response = $this->get(route('trade'));

        $response->assertOk();
        $response->assertSee('What we offer');
        $response->assertSee('bg-surface px-6 pb-20 pt-20 text-surface-dark md:px-12 lg:px-[65px] lg:pb-[150px] lg:pt-[150px]', false);
        $response->assertSee('class="border-t border-surface-dark/20 py-10 lg:py-[50px]"', false);
    }
}
