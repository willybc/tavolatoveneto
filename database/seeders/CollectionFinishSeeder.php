<?php

namespace Database\Seeders;

use App\Models\Collection;
use App\Models\CollectionFinish;
use Illuminate\Database\Seeder;

class CollectionFinishSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedCollection('wide-planks', 'images/collections/wide-planks/', [
            10 => ['name' => "The Natural\nLights", 'subtitle' => '', 'description' => 'The most natural expression of the oak.', 'image' => '700x600_card_normal_naturallight_european-oak-flooring.webp'],
            20 => ['name' => "The Warm\nNaturals", 'subtitle' => '', 'description' => 'Enhances natural warmth. Works with light interiors.', 'image' => '700x600_card_normal_warmnatural_sapwood-free-european-oak.webp'],
            30 => ['name' => "The Neutral\nMid-Tones", 'subtitle' => '', 'description' => 'Rich tone. Works with dark interiors and stone.', 'image' => '700x600_card_normal_naturalmidtone_italian-wood-flooring.webp'],
            40 => ['name' => "Architectural\nBrowns", 'subtitle' => '', 'description' => 'Strong character. Contemporary environments.', 'image' => '700x600_card_normal_architecturalbrown_naturally-dried-wood-flooring.webp'],
            50 => ['name' => "The Smoked\nDarks", 'subtitle' => '', 'description' => 'Ultra-premium. Maximum depth and character.', 'image' => '700x600_card_normal_smokeddark_luxury-wood-flooring-naples.webp'],
        ]);

        $this->seedCollection('parquet-patterns', 'images/collections/parquet-patterns/', [
            10 => ['name' => 'Chevron', 'subtitle' => '', 'description' => 'Defined angles create movement and direction within the space.', 'image' => '1000x1000_card_normal_chevron_chevron-wood-flooring-naples.webp'],
            20 => ['name' => 'Herringbone', 'subtitle' => '', 'description' => 'Interlocking geometry with strong visual structure and rhythm.', 'image' => '1000x1000_card_normal_herringbone_herringbone-wood-flooring.webp'],
            30 => ['name' => 'Custom Geometries', 'subtitle' => '', 'description' => 'Bespoke compositions with metal, glass, or stone inlays — designed per project.', 'image' => '1000x1000_card_normal_geometrics_luxury-geometric-wood-inlays.webp'],
        ]);

        $this->seedCollection('white-oak-series', 'images/collections/white-oak-series/', [
            10 => ['name' => "The Natural\nLights", 'subtitle' => '', 'description' => 'The most natural expression of the oak.', 'image' => '700x600_card_normal_naturallight_european-oak-flooring.webp'],
            20 => ['name' => "The Warm\nNaturals", 'subtitle' => '', 'description' => 'Enhances natural warmth. Works with light interiors.', 'image' => '700x600_card_normal_warmnatural_sapwood-free-european-oak.webp'],
            30 => ['name' => "The Neutral\nMid-Tones", 'subtitle' => '', 'description' => 'Rich tone. Works with dark interiors and stone.', 'image' => '700x600_card_normal_naturalmidtone_italian-wood-flooring.webp'],
            40 => ['name' => "Architectural\nBrowns", 'subtitle' => '', 'description' => 'Strong character. Contemporary environments.', 'image' => '700x600_card_normal_architecturalbrown_naturally-dried-wood-flooring.webp'],
            50 => ['name' => "The Smoked\nDarks", 'subtitle' => '', 'description' => 'Ultra-premium. Maximum depth and character.', 'image' => '700x600_card_normal_smokeddark_luxury-wood-flooring-naples.webp'],
        ]);
    }

    private function seedCollection(string $slug, string $imagePrefix, array $items): void
    {
        $collection = Collection::query()->where('slug', $slug)->first();

        if (! $collection) {
            return;
        }

        foreach ($items as $sortOrder => $item) {
            CollectionFinish::query()->updateOrCreate(
                [
                    'collection_id' => $collection->id,
                    'sort_order' => $sortOrder,
                ],
                [
                    'name' => ['en' => $item['name'], 'it' => $item['name'], 'ru' => $item['name']],
                    'subtitle' => ['en' => $item['subtitle'], 'it' => $item['subtitle'], 'ru' => $item['subtitle']],
                    'description' => ['en' => $item['description'], 'it' => $item['description'], 'ru' => $item['description']],
                    'image_path' => $imagePrefix.$item['image'],
                    'is_visible' => true,
                ],
            );
        }
    }
}
