<?php

namespace Database\Seeders;

use App\Models\AboutCertificationItem;
use Illuminate\Database\Seeder;

class AboutCertificationItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            10 => [
                'title' => ['en' => 'CARB Phase 2', 'it' => 'CARB Phase 2', 'ru' => 'CARB Phase 2'],
                'body' => [
                    'en' => 'Certified for indoor air quality.',
                    'it' => 'Certificato per la qualita dell’aria interna.',
                    'ru' => 'Сертифицировано по качеству воздуха в помещении.',
                ],
            ],
            20 => [
                'title' => ['en' => 'FSC Certified', 'it' => 'FSC Certified', 'ru' => 'FSC Certified'],
                'body' => [
                    'en' => 'Responsibly sourced from certified forests.',
                    'it' => 'Approvvigionamento responsabile da foreste certificate.',
                    'ru' => 'Ответственное сырье из сертифицированных лесов.',
                ],
            ],
            30 => [
                'title' => ['en' => 'Crafted in Italy', 'it' => 'Crafted in Italy', 'ru' => 'Crafted in Italy'],
                'body' => [
                    'en' => 'Precision-milled in Veneto.',
                    'it' => 'Lavorato con precisione in Veneto.',
                    'ru' => 'Точная обработка в Венето.',
                ],
            ],
            40 => [
                'title' => ['en' => 'Sapwood-Free', 'it' => 'Sapwood-Free', 'ru' => 'Sapwood-Free'],
                'body' => [
                    'en' => 'Controlled grading for consistency in tone and performance.',
                    'it' => 'Selezione controllata per coerenza di tono e prestazioni.',
                    'ru' => 'Контролируемая сортировка для стабильности тона и характеристик.',
                ],
            ],
        ];

        foreach ($items as $sortOrder => $item) {
            AboutCertificationItem::query()->firstOrCreate(
                ['sort_order' => $sortOrder],
                [...$item, 'is_visible' => true],
            );
        }
    }
}
