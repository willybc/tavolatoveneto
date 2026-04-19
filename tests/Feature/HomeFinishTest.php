<?php

namespace Tests\Feature;

use App\Models\HomeFinish;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeFinishTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_uses_finish_content(): void
    {
        HomeFinish::query()->create([
            'eyebrow' => ['en' => 'Custom finish eyebrow'],
            'headline_first' => ['en' => 'Custom first'],
            'headline_emphasis' => ['en' => 'custom emphasis'],
            'headline_rest' => ['en' => 'custom rest.'],
            'body' => ['en' => 'Custom finish body.'],
            'features' => ['en' => ['Custom finish feature', 'Another finish feature']],
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Custom finish eyebrow');
        $response->assertSee('Custom first');
        $response->assertSee('custom emphasis');
        $response->assertSee('custom rest.');
        $response->assertSee('Custom finish body.');
        $response->assertSee('Custom finish feature');
    }
}
