<?php

namespace Database\Seeders;

use App\Models\Collection;
use App\Models\CollectionGalleryItem;
use Illuminate\Database\Seeder;

class CollectionGalleryItemSeeder extends Seeder
{
    public function run(): void
    {
        $collection = Collection::query()->where('slug', 'wide-planks')->first();

        if (! $collection) {
            return;
        }

        $items = [
            10 => ['image_path' => 'images/collections/wide-planks/gallery-featured.png', 'layout_variant' => 'featured'],
            20 => ['image_path' => 'images/collections/wide-planks/gallery-1.png', 'layout_variant' => 'standard'],
            30 => ['image_path' => 'images/collections/wide-planks/gallery-2.png', 'layout_variant' => 'standard'],
            40 => ['image_path' => 'images/collections/wide-planks/gallery-3.png', 'layout_variant' => 'standard'],
            50 => ['image_path' => 'images/collections/wide-planks/gallery-4.png', 'layout_variant' => 'standard'],
        ];

        foreach ($items as $sortOrder => $item) {
            CollectionGalleryItem::query()->updateOrCreate(
                [
                    'collection_id' => $collection->id,
                    'sort_order' => $sortOrder,
                ],
                [
                    ...$item,
                    'alt_text' => ['en' => 'Wide Planks interior detail', 'it' => 'Dettaglio interno Wide Planks', 'ru' => 'Деталь интерьера Wide Planks'],
                    'is_visible' => true,
                ],
            );
        }
    }
}
