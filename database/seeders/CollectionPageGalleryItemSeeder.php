<?php

namespace Database\Seeders;

use App\Models\CollectionPage;
use App\Models\CollectionPageGalleryItem;
use Illuminate\Database\Seeder;

class CollectionPageGalleryItemSeeder extends Seeder
{
    public function run(): void
    {
        $page = CollectionPage::query()->first();

        if (! $page) {
            return;
        }

        $items = [
            10 => [
                'image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_all_1_luxury-wood-flooring-collections.webp',
                'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_all_1_luxury-wood-flooring-collections.webp',
                'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_all_1_luxury-wood-flooring-collections.webp',
            ],
            20 => [
                'image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_all_2_italian-wood-flooring-systems.webp',
                'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_all_2_italian-wood-flooring-systems.webp',
                'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_all_2_italian-wood-flooring-systems.webp',
            ],
            30 => [
                'image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_all_3_same-batch-wood-surfaces.webp',
                'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_all_3_same-batch-wood-surfaces.webp',
                'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_all_3_same-batch-wood-surfaces.webp',
            ],
            40 => [
                'image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_all_4_architectural-specification-flooring.webp',
                'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_all_4_architectural-specification-flooring.webp',
                'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_all_4_architectural-specification-flooring.webp',
            ],
        ];

        foreach ($items as $sortOrder => $item) {
            CollectionPageGalleryItem::query()->updateOrCreate(
                [
                    'collection_page_id' => $page->id,
                    'sort_order' => $sortOrder,
                ],
                [
                    ...$item,
                    'alt_text' => [
                        'en' => 'Collections gallery image',
                        'it' => 'Immagine galleria collezioni',
                        'ru' => 'Изображение галереи коллекций',
                    ],
                    'is_visible' => true,
                ],
            );
        }
    }
}
