<?php

namespace Database\Seeders;

use App\Models\CollectionPageItem;
use Illuminate\Database\Seeder;

class CollectionPageItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            10 => [
                'title' => ['en' => 'Wide Planks', 'it' => 'Listoni larghi', 'ru' => 'Широкие доски'],
                'description' => [
                    'en' => 'Extended formats for continuous, uninterrupted surfaces',
                    'it' => 'Formati estesi per superfici continue e ininterrotte',
                    'ru' => 'Удлиненные форматы для непрерывных поверхностей',
                ],
                'image_path' => 'images/collections/1280x1000_card_feature_wideplanks_wide-plank-european-oak-flooring-florida.webp',
                'layout_variant' => 'featured',
            ],
            20 => [
                'title' => ['en' => "Parquet &\nGeometric Patterns", 'it' => "Parquet e\nmotivi geometrici", 'ru' => "Паркет и\nгеометрические узоры"],
                'description' => [
                    'en' => 'Precision-laid compositions with exact alignment in tone and proportion',
                    'it' => 'Composizioni posate con precisione e allineamento esatto di tono e proporzione',
                    'ru' => 'Точные композиции с выверенным совпадением тона и пропорций',
                ],
                'image_path' => 'images/collections/900x900_card_feature_parquet_italian-parquet-flooring.webp',
                'layout_variant' => 'standard',
            ],
            30 => [
                'title' => ['en' => "Stairs &\nVertical Surfaces", 'it' => "Scale e\nsuperfici verticali", 'ru' => "Лестницы и\nвертикальные поверхности"],
                'description' => [
                    'en' => 'Integrated material solutions across every plane',
                    'it' => 'Soluzioni materiche integrate su ogni piano',
                    'ru' => 'Интегрированные материальные решения для каждой плоскости',
                ],
                'image_path' => 'images/collections/1280x1000_card_feature_stairs_european-oak-stair-treads.webp',
                'layout_variant' => 'standard',
            ],
            40 => [
                'title' => ['en' => 'Wood Wall Texture', 'it' => 'Texture parete in legno', 'ru' => 'Деревянная текстура стен'],
                'description' => ['en' => 'Vertical surface applications', 'it' => 'Applicazioni per superfici verticali', 'ru' => 'Применение на вертикальных поверхностях'],
                'image_path' => 'images/collections/1280x1000_card_feature_stairs_european-oak-stair-treads.webp',
                'layout_variant' => 'standard',
            ],
            50 => [
                'title' => ['en' => 'White Oak Series', 'it' => 'Serie rovere bianco', 'ru' => 'Серия белого дуба'],
                'description' => ['en' => 'Color collections · 12 finishes', 'it' => 'Collezioni colore · 12 finiture', 'ru' => 'Цветовые коллекции · 12 покрытий'],
                'image_path' => 'images/collections/1280x1000_card_feature_stairs_european-oak-stair-treads.webp',
                'layout_variant' => 'standard',
            ],
            60 => [
                'title' => ['en' => 'Geometric Inlays', 'it' => 'Intarsi geometrici', 'ru' => 'Геометрические инкрустации'],
                'description' => ['en' => 'Metal · Glass · Stone', 'it' => 'Metallo · Vetro · Pietra', 'ru' => 'Металл · Стекло · Камень'],
                'image_path' => 'images/collections/1280x1000_card_feature_stairs_european-oak-stair-treads.webp',
                'layout_variant' => 'standard',
            ],
        ];

        foreach ($items as $sortOrder => $item) {
            CollectionPageItem::query()->firstOrCreate(
                ['sort_order' => $sortOrder],
                [...$item, 'is_visible' => true],
            );
        }
    }
}
