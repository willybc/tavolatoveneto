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
            10 => ['name' => 'Naturale', 'subtitle' => 'No tint · Raw finish', 'description' => 'The most natural expression of the oak.', 'image' => 'finish-naturale.png'],
            20 => ['name' => 'Miele', 'subtitle' => 'Warm honey · Light', 'description' => 'Enhances natural warmth. Works with light interiors.', 'image' => 'finish-miele.png'],
            30 => ['name' => 'Ambra', 'subtitle' => 'Deep amber · Mid', 'description' => 'Rich tone. Works with dark interiors and stone.', 'image' => 'finish-ambra.png'],
            40 => ['name' => 'Tabacco', 'subtitle' => 'Tobacco brown · Dark', 'description' => 'Strong character. Contemporary environments.', 'image' => 'finish-tabacco.png'],
            50 => ['name' => 'Grafite', 'subtitle' => 'Extra dark · Max depth', 'description' => 'Ultra-premium. Maximum depth and character.', 'image' => 'finish-grafite.png'],
        ]);

        $this->seedCollection('parquet-patterns', 'images/collections/parquet-patterns/', [
            10 => ['name' => 'Chevron', 'subtitle' => '', 'description' => 'Defined angles create movement and direction within the space.', 'image' => 'pattern-chevron.png'],
            20 => ['name' => 'Herringbone', 'subtitle' => '', 'description' => 'Interlocking geometry with strong visual structure and rhythm.', 'image' => 'pattern-herringbone.png'],
            30 => ['name' => 'Custom Geometries', 'subtitle' => '', 'description' => 'Bespoke compositions with metal, glass, or stone inlays — designed per project.', 'image' => 'pattern-custom.png'],
        ]);

        $this->seedCollection('white-oak-series', 'images/collections/white-oak-series/', [
            10 => ['name' => 'Naturale', 'subtitle' => 'No tint · Raw finish', 'description' => 'The most natural expression of the oak.', 'image' => 'finish-naturale.png'],
            20 => ['name' => 'Miele', 'subtitle' => 'Warm honey · Light', 'description' => 'Enhances natural warmth. Works with light interiors.', 'image' => 'finish-miele.png'],
            30 => ['name' => 'Ambra', 'subtitle' => 'Deep amber · Mid', 'description' => 'Rich tone. Works with dark interiors and stone.', 'image' => 'finish-ambra.png'],
            40 => ['name' => 'Tabacco', 'subtitle' => 'Tobacco brown · Dark', 'description' => 'Strong character. Contemporary environments.', 'image' => 'finish-tabacco.png'],
            50 => ['name' => 'Grafite', 'subtitle' => 'Extra dark · Max depth', 'description' => 'Ultra-premium. Maximum depth and character.', 'image' => 'finish-grafite.png'],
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
