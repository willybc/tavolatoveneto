<?php

namespace Database\Seeders;

use App\Models\HomeFooterLink;
use Illuminate\Database\Seeder;

class HomeFooterLinkSeeder extends Seeder
{
    public function run(): void
    {
        $links = [
            ['section' => 'collections', 'label' => ['en' => 'Wide Planks', 'it' => 'Tavole larghe', 'ru' => 'Широкие доски'], 'url' => '/collections/wide-planks', 'sort_order' => 10],
            ['section' => 'collections', 'label' => ['en' => 'White Oak Series', 'it' => 'Serie rovere bianco', 'ru' => 'Серия белого дуба'], 'url' => '/collections/white-oak-series', 'sort_order' => 20],
            ['section' => 'collections', 'label' => ['en' => 'Geometric Inlays', 'it' => 'Intarsi geometrici', 'ru' => 'Геометрические инкрустации'], 'url' => '/collections/geometric-inlays', 'sort_order' => 30],
            ['section' => 'collections', 'label' => ['en' => 'Stairs & Treads', 'it' => 'Scale e gradini', 'ru' => 'Лестницы и ступени'], 'url' => '/collections/stairs-treads', 'sort_order' => 40],

            ['section' => 'applications', 'label' => ['en' => 'Parquet Patterns', 'it' => 'Motivi parquet', 'ru' => 'Паркетные узоры'], 'url' => '/collections/parquet-patterns', 'sort_order' => 10],
            ['section' => 'applications', 'label' => ['en' => 'Wood Panels', 'it' => 'Pannelli in legno', 'ru' => 'Деревянные панели'], 'url' => '/collections/wall-panels', 'sort_order' => 20],
            ['section' => 'applications', 'label' => ['en' => 'Floors', 'it' => 'Pavimenti', 'ru' => 'Полы'], 'url' => '/collections/wide-planks', 'sort_order' => 30],

            ['section' => 'trade', 'label' => ['en' => 'Designer', 'it' => 'Designer', 'ru' => 'Дизайнер'], 'url' => '/trade', 'sort_order' => 10],
            ['section' => 'trade', 'label' => ['en' => 'Builder & Architects', 'it' => 'Costruttori e architetti', 'ru' => 'Строители и архитекторы'], 'url' => '/trade', 'sort_order' => 20],
            ['section' => 'trade', 'label' => ['en' => 'Dealers', 'it' => 'Rivenditori', 'ru' => 'Дилеры'], 'url' => '/contact', 'sort_order' => 30],

            ['section' => 'legal', 'label' => ['en' => 'Image Use', 'it' => 'Uso delle immagini', 'ru' => 'Использование изображений'], 'url' => '#', 'sort_order' => 10],
            ['section' => 'legal', 'label' => ['en' => 'Privacy Policy', 'it' => 'Privacy policy', 'ru' => 'Политика конфиденциальности'], 'url' => '#', 'sort_order' => 20],
        ];

        foreach ($links as $link) {
            HomeFooterLink::query()->firstOrCreate(
                ['section' => $link['section'], 'sort_order' => $link['sort_order']],
                [...$link, 'is_visible' => true],
            );
        }
    }
}
