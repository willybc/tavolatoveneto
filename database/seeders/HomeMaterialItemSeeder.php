<?php

namespace Database\Seeders;

use App\Models\HomeMaterialItem;
use Illuminate\Database\Seeder;

class HomeMaterialItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => ['en' => 'Planks', 'it' => 'Listoni', 'ru' => 'Доски'],
                'image_path' => 'images/materials/800x1200_card_vertical_planks_engineered-european-oak-flooring.webp',
                'image_position' => 'object-[50%_33%]',
                'cta_url' => '/collections/wide-planks',
                'sort_order' => 10,
            ],
            [
                'title' => ['en' => 'Chevron', 'it' => 'Chevron', 'ru' => 'Шеврон'],
                'image_path' => 'images/materials/800x1200_card_vertical_chevron_italian-chevron-wood-flooring.webp',
                'image_position' => 'object-[50%_55%]',
                'cta_url' => '/collections/parquet-patterns',
                'sort_order' => 20,
            ],
            [
                'title' => ['en' => 'Stair', 'it' => 'Scala', 'ru' => 'Лестница'],
                'image_path' => 'images/materials/800x1200_card_vertical_stairs_wood-stair-treads-miami.webp',
                'image_position' => 'object-[50%_50%]',
                'cta_url' => '/collections/stairs-treads',
                'sort_order' => 30,
            ],
            [
                'title' => ['en' => 'Wall Panels', 'it' => 'Pannelli parete', 'ru' => 'Стеновые панели'],
                'image_path' => 'images/materials/800x1200_card_vertical_wallpanel_architectural-wood-wall-panels.webp',
                'image_position' => 'object-[50%_30%]',
                'cta_url' => '/collections/wall-panels',
                'sort_order' => 40,
            ],
        ];

        foreach ($items as $item) {
            HomeMaterialItem::query()->updateOrCreate(
                ['sort_order' => $item['sort_order']],
                [...$item, 'is_visible' => true],
            );
        }
    }
}
