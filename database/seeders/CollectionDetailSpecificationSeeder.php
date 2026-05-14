<?php

namespace Database\Seeders;

use App\Models\Collection;
use App\Models\CollectionDetailSpecification;
use Illuminate\Database\Seeder;

class CollectionDetailSpecificationSeeder extends Seeder
{
    public function run(): void
    {
        $collection = Collection::query()->where('slug', 'wide-planks')->first();

        if (! $collection) {
            return;
        }

        $items = [
            10 => ['label' => 'Construction', 'value' => 'Engineered and solid construction available'],
            20 => ['label' => 'Finish', 'value' => 'Naturally dried — never UV-cured'],
            30 => ['label' => 'Formats', 'value' => 'Standard & custom dimensions'],
            40 => ['label' => 'Installation', 'value' => 'Floating · Glue-down · Nail-down'],
            50 => ['label' => 'Production', 'value' => '10-12 weeks · Made in Veneto'],
        ];

        foreach ($items as $sortOrder => $item) {
            CollectionDetailSpecification::query()->updateOrCreate(
                [
                    'collection_id' => $collection->id,
                    'sort_order' => $sortOrder,
                ],
                [
                    'label' => ['en' => $item['label'], 'it' => $item['label'], 'ru' => $item['label']],
                    'value' => ['en' => $item['value'], 'it' => $item['value'], 'ru' => $item['value']],
                    'is_visible' => true,
                ],
            );
        }
    }
}
