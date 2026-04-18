<?php

namespace Database\Seeders;

use App\Models\HomeHero;
use Illuminate\Database\Seeder;

class HomeHeroSeeder extends Seeder
{
    public function run(): void
    {
        HomeHero::query()->firstOrCreate([], [
            'eyebrow' => [
                'en' => 'Crafted in Italy',
                'it' => 'Realizzato in Italia',
                'ru' => 'Сделано в Италии',
            ],
            'headline_prefix' => [
                'en' => 'Engineered to ',
                'it' => 'Progettato per ',
                'ru' => 'Создано, чтобы ',
            ],
            'headline_emphasis' => [
                'en' => 'age',
                'it' => 'invecchiare',
                'ru' => 'стареть',
            ],
            'headline_suffix' => [
                'en' => 'beautifully',
                'it' => 'splendidamente',
                'ru' => ' красиво',
            ],
            'body' => [
                'en' => 'Naturally dried finishes - not UV-cured - designed for long-term performance.',
                'it' => 'Finiture essiccate naturalmente, non polimerizzate UV, pensate per prestazioni durature.',
                'ru' => 'Покрытия естественной сушки, не UV-отверждения, рассчитанные на долгий срок службы.',
            ],
            'cta_label' => [
                'en' => 'Request trade access',
                'it' => 'Richiedi accesso trade',
                'ru' => 'Запросить trade-доступ',
            ],
            'cta_url' => '#trade',
            'image_path' => 'images/home/hero.png',
            'is_visible' => true,
        ]);
    }
}
