<?php

namespace Database\Seeders;

use App\Models\TradeStory;
use Illuminate\Database\Seeder;

class TradeStorySeeder extends Seeder
{
    public function run(): void
    {
        TradeStory::query()->firstOrCreate(
            ['id' => 1],
            [
                'eyebrow' => ['en' => 'Trade story', 'it' => 'Trade story', 'ru' => 'Trade story'],
                'headline_line_one' => ['en' => 'A specification-', 'it' => 'Un partner', 'ru' => 'Партнер'],
                'headline_line_two' => ['en' => 'level material', 'it' => 'di livello', 'ru' => 'на уровне'],
                'headline_line_three' => ['en' => 'partner.', 'it' => 'progettuale.', 'ru' => 'спецификации.'],
                'headline_line_four' => ['en' => '', 'it' => '', 'ru' => ''],
                'is_visible' => true,
            ],
        );
    }
}
