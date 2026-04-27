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
                'eyebrow' => ['en' => 'Our story', 'it' => 'La nostra storia', 'ru' => 'Наша история'],
                'headline_line_one' => ['en' => 'A material', 'it' => 'Un materiale', 'ru' => 'Материал,'],
                'headline_line_two' => ['en' => 'that performs', 'it' => 'che rende', 'ru' => 'который стареет'],
                'headline_line_three' => ['en' => 'as beautifully', 'it' => 'splendidamente', 'ru' => 'так же красиво,'],
                'headline_line_four' => ['en' => 'as it ages.', 'it' => 'nel tempo.', 'ru' => 'как и выглядит.'],
                'is_visible' => true,
            ],
        );
    }
}
