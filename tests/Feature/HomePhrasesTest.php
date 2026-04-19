<?php

namespace Tests\Feature;

use App\Models\HomePhrase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePhrasesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_uses_visible_phrase_content(): void
    {
        HomePhrase::query()->create([
            'placement' => 'intro',
            'start_text' => ['en' => 'Custom intro start '],
            'highlight_text' => ['en' => 'custom intro highlight'],
            'end_text' => ['en' => ' custom intro end.'],
            'sort_order' => 10,
            'is_visible' => true,
        ]);

        HomePhrase::query()->create([
            'placement' => 'closing',
            'eyebrow' => ['en' => 'Custom closing eyebrow'],
            'highlight_text' => ['en' => 'custom closing highlight'],
            'headline_first' => ['en' => 'Custom headline first'],
            'headline_second' => ['en' => 'Custom headline second'],
            'headline_third_prefix' => ['en' => 'Custom prefix '],
            'note_first' => ['en' => 'Custom note first'],
            'note_second' => ['en' => 'Custom note second'],
            'note_third' => ['en' => 'Custom note third'],
            'sort_order' => 20,
            'is_visible' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Custom intro start');
        $response->assertSee('custom intro highlight');
        $response->assertSee('custom intro end.');
        $response->assertSee('Custom closing eyebrow');
        $response->assertSee('Custom headline first');
        $response->assertSee('custom closing highlight');
        $response->assertSee('Custom note third');
    }
}
