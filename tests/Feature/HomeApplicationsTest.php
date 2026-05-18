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
    }
}
