<?php

namespace Database\Seeders;

use App\Models\HomeCollectionItem;
use Illuminate\Database\Seeder;

class HomeCollectionItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => [
                    'en' => 'Wide Planks',
                    'it' => 'Listoni larghi',
                    'ru' => 'Широкие доски',
                ],
                'description' => [
                    'en' => 'Extended formats for seamless surfaces',
                    'it' => 'Formati estesi per superfici continue',
                    'ru' => 'Удлиненные форматы для бесшовных поверхностей',
                ],
                'image_path' => 'images/collections/wide-planks.png',
                'layout_variant' => 'featured',
                'sort_order' => 10,
            ],
            [
                'title' => [
                    'en' => "Parquet &\nGeometric Patterns",
                    'it' => "Parquet e\nmotivi geometrici",
                    'ru' => "Паркет и\nгеометрические узоры",
                ],
                'description' => [
                    'en' => 'Precision-laid geometric compositions',
                    'it' => 'Composizioni geometriche di precisione',
                    'ru' => 'Точные геометрические композиции',
                ],
                'image_path' => 'images/collections/parquet-patterns.png',
                'layout_variant' => 'standard',
                'sort_order' => 20,
            ],
            [
                'title' => [
                    'en' => "Stairs &\nVertical Surfaces",
                    'it' => "Scale e\nsuperfici verticali",
                    'ru' => "Лестницы и\nвертикальные поверхности",
                ],
                'description' => [
                    'en' => 'Material continuity across all planes',
                    'it' => 'Continuita materica su tutti i piani',
                    'ru' => 'Материальная непрерывность во всех плоскостях',
                ],
                'image_path' => 'images/collections/stairs-surfaces.png',
                'layout_variant' => 'standard',
                'sort_order' => 30,
            ],
        ];

        foreach ($items as $item) {
            HomeCollectionItem::query()->firstOrCreate(
                ['sort_order' => $item['sort_order']],
                [...$item, 'is_visible' => true],
            );
        }
    }
}
