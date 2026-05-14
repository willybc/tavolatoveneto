<?php

namespace Database\Seeders;

use App\Models\Collection;
use App\Models\CollectionFinish;
use Illuminate\Database\Seeder;

class CollectionFinishSeeder extends Seeder
{
    public function run(): void
    {
        $collection = Collection::query()->where('slug', 'wide-planks')->first();

        if (! $collection) {
            return;
        }

        $items = [
            10 => ['name' => 'Naturale', 'subtitle' => 'No tint · Raw', 'description' => 'The most natural expression. Lets the grain speak unfiltered.'],
            20 => ['name' => 'Miele', 'subtitle' => 'Warm honey', 'description' => 'Enhances the natural warmth. Works with light interiors.'],
            30 => ['name' => 'Ambra', 'subtitle' => 'Deep amber', 'description' => 'Rich tone. Works with dark interiors and stone.'],
            40 => ['name' => 'Tabacco', 'subtitle' => 'Tobacco brown', 'description' => 'Strong character. For contemporary, dark environments.'],
            50 => ['name' => 'Grafite', 'subtitle' => 'Extra dark', 'description' => 'Maximum depth. Ultra-premium residential environments.'],
        ];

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
                    'image_path' => 'images/collections/wide-planks/finish-oak.png',
                    'is_visible' => true,
                ],
            );
        }
    }
}
