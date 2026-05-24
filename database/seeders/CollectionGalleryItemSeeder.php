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
            10 => ['image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_wideplanks_1_wide-plank-european-oak-flooring.webp', 'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_wideplanks_1_wide-plank-european-oak-flooring.webp', 'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_wideplanks_1_wide-plank-european-oak-flooring.webp', 'layout_variant' => 'featured'],
            20 => ['image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_wideplanks_2_naturally-dried-wide-plank.webp', 'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_wideplanks_2_naturally-dried-wide-plank.webp', 'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_wideplanks_2_naturally-dried-wide-plank.webp', 'layout_variant' => 'standard'],
            30 => ['image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_wideplanks_3_italian-crafted-wood-flooring.webp', 'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_wideplanks_3_italian-crafted-wood-flooring.webp', 'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_wideplanks_3_italian-crafted-wood-flooring.webp', 'layout_variant' => 'standard'],
            40 => ['image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_wideplanks_4_engineered-european-oak-flooring.webp', 'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_wideplanks_4_engineered-european-oak-flooring.webp', 'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_wideplanks_4_engineered-european-oak-flooring.webp', 'layout_variant' => 'standard'],
        ]);

        $this->seedCollection('parquet-patterns', 'Parquet & Patterns interior detail', [
            10 => ['image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_parquet_1_chevron-wood-flooring.webp', 'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_parquet_1_chevron-wood-flooring.webp', 'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_parquet_1_chevron-wood-flooring.webp', 'layout_variant' => 'featured'],
            20 => ['image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_parquet_2_herringbone-wood-flooring.webp', 'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_parquet_2_herringbone-wood-flooring.webp', 'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_parquet_2_herringbone-wood-flooring.webp', 'layout_variant' => 'standard'],
            30 => ['image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_parquet_3_italian-parquet-manufacturer.webp', 'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_parquet_3_italian-parquet-manufacturer.webp', 'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_parquet_3_italian-parquet-manufacturer.webp', 'layout_variant' => 'standard'],
            40 => ['image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_parquet_4_custom-parquet-flooring.webp', 'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_parquet_4_custom-parquet-flooring.webp', 'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_parquet_4_custom-parquet-flooring.webp', 'layout_variant' => 'standard'],
        ]);

        $this->seedCollection('wall-panels', 'Wall Panels interior detail', [
            10 => ['image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_wallpanel_1_wood-wall-panels.webp', 'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_wallpanel_1_wood-wall-panels.webp', 'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_wallpanel_1_wood-wall-panels.webp', 'layout_variant' => 'featured'],
            20 => ['image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_wallpanel_2_european-oak-wall-paneling.webp', 'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_wallpanel_2_european-oak-wall-paneling.webp', 'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_wallpanel_2_european-oak-wall-paneling.webp', 'layout_variant' => 'standard'],
            30 => ['image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_wallpanel_3_architectural-wall-surfaces.webp', 'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_wallpanel_3_architectural-wall-surfaces.webp', 'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_wallpanel_3_architectural-wall-surfaces.webp', 'layout_variant' => 'standard'],
            40 => ['image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_wallpanel_4_italian-wood-wall-panels.webp', 'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_wallpanel_4_italian-wood-wall-panels.webp', 'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_wallpanel_4_italian-wood-wall-panels.webp', 'layout_variant' => 'standard'],
        ]);

        $this->seedCollection('stairs-treads', 'Stairs & Treads interior detail', [
            10 => ['image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_stairs_1_modern-wood-stair-treads.webp', 'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_stairs_1_modern-wood-stair-treads.webp', 'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_stairs_1_modern-wood-stair-treads.webp', 'layout_variant' => 'featured'],
            20 => ['image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_stairs_2_european-oak-stair-treads.webp', 'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_stairs_2_european-oak-stair-treads.webp', 'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_stairs_2_european-oak-stair-treads.webp', 'layout_variant' => 'standard'],
            30 => ['image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_stairs_3_same-batch-wood-stairs.webp', 'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_stairs_3_same-batch-wood-stairs.webp', 'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_stairs_3_same-batch-wood-stairs.webp', 'layout_variant' => 'standard'],
            40 => ['image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_stairs_4_architectural-stair-surfaces.webp', 'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_stairs_4_architectural-stair-surfaces.webp', 'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_stairs_4_architectural-stair-surfaces.webp', 'layout_variant' => 'standard'],
        ]);

        $this->seedCollection('white-oak-series', 'White Oak Series interior detail', [
            10 => ['image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_whiteoakseries_1_sapwood-free-european-oak.webp', 'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_whiteoakseries_1_sapwood-free-european-oak copia.webp', 'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_whiteoakseries_1_sapwood-free-european-oak.webp', 'layout_variant' => 'featured'],
            20 => ['image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_whiteoakseries_2_naturally-dried-white-oak.webp', 'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_whiteoakseries_2_naturally-dried-white-oak.webp', 'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_whiteoakseries_2_naturally-dried-white-oak.webp', 'layout_variant' => 'standard'],
            30 => ['image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_whiteoakseries_3_matte-finish-wood-flooring.webp', 'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_whiteoakseries_3_matte-finish-wood-flooring.webp', 'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_whiteoakseries_3_matte-finish-wood-flooring.webp', 'layout_variant' => 'standard'],
            40 => ['image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_whiteoakseries_4_consistent-tone-wood-flooring.webp', 'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_whiteoakseries_4_consistent-tone-wood-flooring.webp', 'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_whiteoakseries_4_consistent-tone-wood-flooring.webp', 'layout_variant' => 'standard'],
        ]);

        $this->seedCollection('geometric-inlays', 'Geometric Inlays interior detail', [
            10 => ['image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_geometric_1_geometric-wood-flooring.webp', 'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_geometric_1_geometric-wood-flooring.webp', 'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_geometric_1_geometric-wood-flooring.webp', 'layout_variant' => 'featured'],
            20 => ['image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_geometric_2_custom-wood-inlays.webp', 'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_geometric_2_custom-wood-inlays.webp', 'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_geometric_2_custom-wood-inlays.webp', 'layout_variant' => 'standard'],
            30 => ['image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_geometric_3_architectural-wood-patterns.webp', 'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_geometric_3_architectural-wood-patterns.webp', 'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_geometric_3_architectural-wood-patterns.webp', 'layout_variant' => 'standard'],
            40 => ['image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_geometric_4_precision-milled-parquet.webp', 'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_geometric_4_precision-milled-parquet.webp', 'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_geometric_4_precision-milled-parquet.webp', 'layout_variant' => 'standard'],
            50 => ['image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_geometric_5_luxury-geometric-wood-surfaces.webp', 'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_geometric_5_luxury-geometric-wood-surfaces.webp', 'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_geometric_5_luxury-geometric-wood-surfaces.webp', 'layout_variant' => 'standard'],
            60 => ['image_path' => 'images/collections/page-gallery/1920x1000_carrousel_collections_geometric_6_architectural-wood-patterns.webp', 'mobile_image_path' => 'images/collections/page-gallery/700x700_carrousel_collections_geometric_6_architectural-wood-patterns.webp', 'thumbnail_image_path' => 'images/collections/page-gallery/900x900_carrousel_collections_geometric_6_architectural-wood-patterns.webp', 'layout_variant' => 'standard'],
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
