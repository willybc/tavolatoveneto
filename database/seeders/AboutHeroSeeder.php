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
                    'en' => 'Wood surfaces specified for refined residential interiors. Crafted in Italy.',
                    'it' => 'Superfici in legno progettate per interni residenziali raffinati. Realizzate in Italia.',
                    'ru' => 'Деревянные поверхности для изысканных жилых интерьеров. Сделано в Италии.',
                ],
                'image_path' => 'images/about/1920x1200_about_us_italian-crafted-european-oak-flooring.webp',
                'is_visible' => true,
            ],
        );
    }
}
