<?php

namespace Database\Seeders;

use App\Models\TradeHero;
use Illuminate\Database\Seeder;

class TradeHeroSeeder extends Seeder
{
    public function run(): void
    {
        TradeHero::query()->updateOrCreate(
            ['id' => 1],
            [
                'eyebrow' => [
                    'en' => 'A Partner in Specification',
                    'it' => 'Un partner nella specifica',
                    'ru' => 'Партнер в спецификации',
                ],
                'headline_line_one' => ['en' => 'A material', 'it' => 'Una partnership', 'ru' => 'Материальное'],
                'headline_line_two' => ['en' => 'partnership for', 'it' => 'sui materiali per', 'ru' => 'партнерство для'],
                'headline_line_three' => ['en' => 'refined residential', 'it' => 'interni residenziali', 'ru' => 'изысканных жилых'],
                'headline_line_four' => ['en' => 'interiors.', 'it' => 'raffinati.', 'ru' => 'интерьеров.'],
                'body' => [
                    'en' => 'Tavolato Veneto works directly with designers, architects, and builders as a material partner for high-end interiors.',
                    'it' => 'Tavolato Veneto collabora direttamente con designer, architetti e costruttori come partner di materiale per interni di alto livello.',
                    'ru' => 'Tavolato Veneto работает напрямую с дизайнерами, архитекторами и застройщиками как партнер по материалам для премиальных интерьеров.',
                ],
                'image_path' => 'images/trade/1920x1200_trade_architectural-wood-surfaces-florida.webp',
                'mobile_image_path' => 'images/trade/1200x1600_trade_architectural-wood-surfaces-florida.webp',
                'is_visible' => true,
            ],
        );
    }
}
