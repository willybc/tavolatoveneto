<?php

namespace Database\Seeders;

use App\Models\HomeGalleryItem;
use Illuminate\Database\Seeder;

class HomeGalleryItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'image_path' => 'images/gallery/kitchen.png',
                'alt_text' => [
                    'en' => 'Kitchen with Tavolato Veneto wood surfaces',
                    'it' => 'Cucina con superfici in legno Tavolato Veneto',
                    'ru' => 'Кухня с деревянными поверхностями Tavolato Veneto',
                ],
                'layout_variant' => 'featured',
                'image_position' => 'object-center',
                'sort_order' => 10,
            ],
            [
                'image_path' => 'images/gallery/dining.png',
                'alt_text' => [
                    'en' => 'Dining interior with wood flooring',
                    'it' => 'Interno dining con pavimento in legno',
                    'ru' => 'Обеденный интерьер с деревянным полом',
                ],
                'layout_variant' => 'standard',
                'image_position' => 'object-center',
                'sort_order' => 20,
            ],
            [
                'image_path' => 'images/gallery/stairs.png',
                'alt_text' => [
                    'en' => 'Wood stairs and treads',
                    'it' => 'Scale e gradini in legno',
                    'ru' => 'Деревянные лестницы и ступени',
                ],
                'layout_variant' => 'standard',
                'image_position' => 'object-[50%_58%]',
                'sort_order' => 30,
            ],
            [
                'image_path' => 'images/gallery/wall.png',
                'alt_text' => [
                    'en' => 'Wood wall panel installation',
                    'it' => 'Installazione di pannelli parete in legno',
                    'ru' => 'Монтаж деревянных стеновых панелей',
                ],
                'layout_variant' => 'standard',
                'image_position' => 'object-[50%_55%]',
                'sort_order' => 40,
            ],
        ];

        foreach ($items as $item) {
            HomeGalleryItem::query()->firstOrCreate(
                ['sort_order' => $item['sort_order']],
                [...$item, 'is_visible' => true],
            );
        }
    }
}
