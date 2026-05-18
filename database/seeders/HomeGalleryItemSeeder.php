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
                'image_path' => 'images/gallery/1920x1000_carrousel_home_1_luxury-wood-flooring-naples-fl.webp',
                'alt_text' => [
                    'en' => 'Kitchen with Tavolato Veneto wood surfaces',
                    'it' => 'Cucina con superfici in legno Tavolato Veneto',
                    'ru' => 'Кухня с деревянными поверхностями Tavolato Veneto',
                ],
                'layout_variant' => 'featured',
                'image_position' => 'h-[135.16%] w-[112.5%] left-0 top-[-19.41%] object-cover',
                'sort_order' => 10,
            ],
            [
                'image_path' => 'images/gallery/900x900_carrousel_collections_wideplanks_3_italian-crafted-wood-flooring.webp',
                'alt_text' => [
                    'en' => 'Dining interior with wood flooring',
                    'it' => 'Interno dining con pavimento in legno',
                    'ru' => 'Обеденный интерьер с деревянным полом',
                ],
                'layout_variant' => 'standard',
                'image_position' => 'inset-0 size-full object-cover',
                'sort_order' => 20,
            ],
            [
                'image_path' => 'images/gallery/900x900_carrousel_collections_all_1_luxury-wood-flooring-collections.webp',
                'alt_text' => [
                    'en' => 'Wood stairs and treads',
                    'it' => 'Scale e gradini in legno',
                    'ru' => 'Деревянные лестницы и ступени',
                ],
                'layout_variant' => 'standard',
                'image_position' => 'h-[169.88%] w-[106.36%] left-[-2.54%] top-[-40.02%] object-cover',
                'sort_order' => 30,
            ],
            [
                'image_path' => 'images/gallery/900x900_carrousel_collections_all_4_architectural-specification-flooring.webp',
                'alt_text' => [
                    'en' => 'Wood wall panel installation',
                    'it' => 'Installazione di pannelli parete in legno',
                    'ru' => 'Монтаж деревянных стеновых панелей',
                ],
                'layout_variant' => 'standard',
                'image_position' => 'h-[160.41%] w-full left-0 top-[-36.29%] object-cover',
                'sort_order' => 40,
            ],
        ];

        foreach ($items as $item) {
            HomeGalleryItem::query()->updateOrCreate(
                ['sort_order' => $item['sort_order']],
                [...$item, 'is_visible' => true],
            );
        }
    }
}
