<?php

namespace Database\Seeders;

use App\Models\HomeHero;
use Illuminate\Database\Seeder;

class HomeHeroSeeder extends Seeder
{
    public function run(): void
    {
        HomeHero::query()->updateOrCreate([], [
            'eyebrow' => [
                'en' => 'Crafted in Italy',
                'it' => 'Realizzato in Italia',
                'ru' => 'Сделано в Италии',
            ],
            'headline_prefix' => [
                'en' => 'Engineered ',
                'it' => 'Progettato  ',
                'ru' => 'Создано,  ',
            ],
            'headline_emphasis' => [
                'en' => 'to age',
                'it' => 'per invecchiare',
                'ru' => 'чтобы стареть',
            ],
            'headline_suffix' => [
                'en' => 'beautifully',
                'it' => 'splendidamente',
                'ru' => ' красиво',
            ],
            'body' => [
                'en' => "Naturally dried finishes — not UV-cured.\nDesigned to perform beautifully over time.",
                'it' => "Finiture essiccate naturalmente — non UV.\nProgettate per performare magnificamente nel tempo.",
                'ru' => "Покрытия естественной сушки — без UV-отверждения.\nСозданы, чтобы красиво служить со временем.",
            ],
            'cta_label' => [
                'en' => 'Request trade access',
                'it' => 'Richiedi accesso trade',
                'ru' => 'Запросить trade-доступ',
            ],
            'cta_url' => '/trade',
            'image_path' => 'images/home/1920x1200_home_naturally-dried-wood-flooring-naples.webp',
            'mobile_image_path' => 'images/home/1200x1600_home_naturally-dried-wood-flooring-naples.webp',
            'is_visible' => true,
        ]);
    }
}
