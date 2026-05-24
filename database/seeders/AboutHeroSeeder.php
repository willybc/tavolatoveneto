<?php

namespace Database\Seeders;

use App\Models\AboutHero;
use Illuminate\Database\Seeder;

class AboutHeroSeeder extends Seeder
{
    public function run(): void
    {
        AboutHero::query()->updateOrCreate(
            ['id' => 1],
            [
                'headline_line_one' => ['en' => 'The', 'it' => 'The', 'ru' => 'The'],
                'headline_line_two' => ['en' => 'Architecture', 'it' => 'Architecture', 'ru' => 'Architecture'],
                'headline_line_three' => ['en' => 'of Wood.', 'it' => 'of Wood.', 'ru' => 'of Wood.'],
                'body' => [
                    'en' => "Italian-crafted European oak flooring\nfor luxury residential interiors.",
                    'it' => "Pavimenti in rovere europeo lavorati in Italia\nper interni residenziali di lusso.",
                    'ru' => "Паркет из европейского дуба итальянского производства\nдля интерьеров класса люкс.",
                ],
                'image_path' => 'images/about/1920x1200_about_us_italian-crafted-european-oak-flooring.webp',
                'mobile_image_path' => 'images/about/1200x1600_about_us_italian-crafted-european-oak-flooring.webp',
                'is_visible' => true,
            ],
        );
    }
}
