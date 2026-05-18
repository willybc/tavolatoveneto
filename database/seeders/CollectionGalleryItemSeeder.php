<?php

namespace Database\Seeders;

use App\Models\Collection;
use App\Models\CollectionGalleryItem;
use Illuminate\Database\Seeder;

class CollectionGalleryItemSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedCollection('wide-planks', 'Wide Planks interior detail', [
            10 => ['image_path' => 'images/collections/wide-planks/1280x1000_card_feature_wideplanks_wide-plank-european-oak-flooring-florida.webp', 'layout_variant' => 'featured'],
            20 => ['image_path' => 'images/collections/wide-planks/gallery-1.png', 'layout_variant' => 'standard'],
            30 => ['image_path' => 'images/collections/wide-planks/gallery-2.png', 'layout_variant' => 'standard'],
            40 => ['image_path' => 'images/collections/wide-planks/gallery-3.png', 'layout_variant' => 'standard'],
            50 => ['image_path' => 'images/collections/wide-planks/gallery-4.png', 'layout_variant' => 'standard'],
        ]);

        $this->seedCollection('parquet-patterns', 'Parquet & Patterns interior detail', [
            10 => ['image_path' => 'images/collections/parquet-patterns/gallery-featured.png', 'layout_variant' => 'featured'],
            20 => ['image_path' => 'images/collections/parquet-patterns/gallery-1.png', 'layout_variant' => 'standard'],
            30 => ['image_path' => 'images/collections/parquet-patterns/gallery-2.png', 'layout_variant' => 'standard'],
            40 => ['image_path' => 'images/collections/parquet-patterns/gallery-3.png', 'layout_variant' => 'standard'],
            50 => ['image_path' => 'images/collections/parquet-patterns/gallery-4.png', 'layout_variant' => 'standard'],
        ]);

        $this->seedCollection('wall-panels', 'Wall Panels interior detail', [
            10 => ['image_path' => 'images/collections/wall-panels/gallery-featured.png', 'layout_variant' => 'featured'],
            20 => ['image_path' => 'images/collections/wall-panels/gallery-1.png', 'layout_variant' => 'standard'],
            30 => ['image_path' => 'images/collections/wall-panels/gallery-2.png', 'layout_variant' => 'standard'],
            40 => ['image_path' => 'images/collections/wall-panels/gallery-3.png', 'layout_variant' => 'standard'],
            50 => ['image_path' => 'images/collections/wall-panels/gallery-4.png', 'layout_variant' => 'standard'],
        ]);

        $this->seedCollection('stairs-treads', 'Stairs & Treads interior detail', [
            10 => ['image_path' => 'images/collections/stairs-treads/gallery-featured.png', 'layout_variant' => 'featured'],
            20 => ['image_path' => 'images/collections/stairs-treads/gallery-1.png', 'layout_variant' => 'standard'],
            30 => ['image_path' => 'images/collections/stairs-treads/gallery-2.png', 'layout_variant' => 'standard'],
            40 => ['image_path' => 'images/collections/stairs-treads/gallery-3.png', 'layout_variant' => 'standard'],
            50 => ['image_path' => 'images/collections/stairs-treads/gallery-4.png', 'layout_variant' => 'standard'],
        ]);

        $this->seedCollection('white-oak-series', 'White Oak Series interior detail', [
            10 => ['image_path' => 'images/collections/white-oak-series/gallery-featured.png', 'layout_variant' => 'featured'],
            20 => ['image_path' => 'images/collections/white-oak-series/gallery-1.png', 'layout_variant' => 'standard'],
            30 => ['image_path' => 'images/collections/white-oak-series/gallery-2.png', 'layout_variant' => 'standard'],
            40 => ['image_path' => 'images/collections/white-oak-series/gallery-3.png', 'layout_variant' => 'standard'],
            50 => ['image_path' => 'images/collections/white-oak-series/gallery-4.png', 'layout_variant' => 'standard'],
        ]);

        $this->seedCollection('geometric-inlays', 'Geometric Inlays interior detail', [
            10 => ['image_path' => 'images/collections/geometric-inlays/gallery-featured.png', 'layout_variant' => 'featured'],
            20 => ['image_path' => 'images/collections/geometric-inlays/gallery-1.png', 'layout_variant' => 'standard'],
            30 => ['image_path' => 'images/collections/geometric-inlays/gallery-2.png', 'layout_variant' => 'standard'],
            40 => ['image_path' => 'images/collections/geometric-inlays/gallery-3.png', 'layout_variant' => 'standard'],
            50 => ['image_path' => 'images/collections/geometric-inlays/gallery-4.png', 'layout_variant' => 'standard'],
        ]);
    }

    private function seedCollection(string $slug, string $altText, array $items): void
    {
        $collection = Collection::query()->where('slug', $slug)->first();

        if (! $collection) {
            return;
        }

        foreach ($items as $sortOrder => $item) {
            CollectionGalleryItem::query()->updateOrCreate(
                [
                    'collection_id' => $collection->id,
                    'sort_order' => $sortOrder,
                ],
                [
                    ...$item,
                    'alt_text' => ['en' => $altText, 'it' => $altText, 'ru' => $altText],
                    'is_visible' => true,
                ],
            );
        }
    }
}
