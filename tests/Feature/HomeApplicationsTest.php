<?php

namespace Tests\Feature;

use App\Models\HomeApplication;
use App\Models\HomeApplicationItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeApplicationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_uses_visible_application_content(): void
    {
        HomeApplication::query()->create([
            'eyebrow' => ['en' => 'Custom applications'],
            'cta_label' => ['en' => 'Open samples'],
            'cta_url' => '#custom-applications',
        ]);

        HomeApplicationItem::query()->create([
            'eyebrow' => ['en' => 'Custom application eyebrow'],
            'title' => ['en' => 'Custom application'],
            'body' => ['en' => 'Custom application body'],
            'image_path' => 'images/applications/1280x600_home_application_parquet_patterns_wood-flooring.webp',
            'alignment' => 'left',
            'content_offset' => 'lg:ml-16',
            'image_position' => 'object-[50%_54%]',
            'overlay_variant' => 'soft',
            'sort_order' => 10,
            'is_visible' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Custom applications');
        $response->assertSee('Open samples');
        $response->assertSee('#custom-applications');
        $response->assertSee('Custom application eyebrow');
        $response->assertSee('Custom application');
        $response->assertSee('Custom application body');
        $response->assertSee('mt-5 font-serif text-[52px] font-semibold italic leading-none md:text-[65px]', false);
        $response->assertSee('mt-[50px] font-alt text-lg leading-[1.5] md:text-xl md:leading-[1.5]', false);
    }

    public function test_home_normalizes_legacy_right_application_offset_to_the_edge(): void
    {
        HomeApplication::query()->create([
            'eyebrow' => ['en' => 'Applications'],
            'cta_label' => ['en' => 'Open samples'],
            'cta_url' => '#applications',
        ]);

        HomeApplicationItem::query()->create([
            'eyebrow' => ['en' => 'Vertical Integration'],
            'title' => ['en' => 'Wall Panels'],
            'body' => ['en' => 'Continuity beyond the floor.'],
            'image_path' => 'images/applications/1280x600_home_application_wallpanel_wood-flooring.webp',
            'alignment' => 'right',
            'content_offset' => 'lg:mr-[260px]',
            'image_position' => 'object-[50%_55%]',
            'overlay_variant' => 'warm',
            'sort_order' => 20,
            'is_visible' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('lg:mr-16', false);
        $response->assertDontSee('lg:mr-[260px]', false);
    }
}
