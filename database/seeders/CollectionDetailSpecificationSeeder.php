<?php

namespace Database\Seeders;

use App\Models\Collection;
use App\Models\CollectionDetailSpecification;
use Illuminate\Database\Seeder;

class CollectionDetailSpecificationSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedCollection('wide-planks', [
            10 => ['label' => 'Construction', 'value' => 'Engineered and solid construction available'],
            20 => ['label' => 'Finish', 'value' => 'Naturally dried — never UV-cured'],
            30 => ['label' => 'Formats', 'value' => 'Standard & custom dimensions'],
            40 => ['label' => 'Installation', 'value' => 'Floating · Glue-down · Nail-down'],
            50 => ['label' => 'Production', 'value' => '10-12 weeks · Made in Veneto'],
        ]);

        $this->seedCollection('parquet-patterns', [
            10 => ['label' => 'Patterns available', 'value' => 'Chevron · Herringbone · Custom'],
            20 => ['label' => 'Batch compatibility', 'value' => 'Same run as planks, stairs & walls'],
            30 => ['label' => 'Precision alignment', 'value' => 'Precision-cut for exact alignment'],
            40 => ['label' => 'Finish', 'value' => 'Naturally dried — never UV-cured'],
            50 => ['label' => 'Custom geometries', 'value' => 'Available per project'],
        ]);

        $this->seedCollection('wall-panels', [
            10 => ['label' => 'Compatibility', 'value' => 'Same batch as floor and stairs'],
            20 => ['label' => 'Grain control', 'value' => 'Matched within each production batch'],
            30 => ['label' => 'Finish', 'value' => 'Coordinated with flooring collections'],
            40 => ['label' => 'Formats', 'value' => 'Custom dimensions per project'],
            50 => ['label' => 'Production', 'value' => '10–12 weeks · Made in Veneto'],
        ]);

        $this->seedCollection('stairs-treads', [
            10 => ['label' => 'Material continuity', 'value' => 'Same run as planks and wall panels'],
            20 => ['label' => 'Integrated elements', 'value' => 'Treads · Risers · Transition profiles'],
            30 => ['label' => 'Grading', 'value' => 'Tonal consistency across adjoining elements'],
            40 => ['label' => 'Finish', 'value' => 'Naturally dried · Coordinated with flooring finish'],
            50 => ['label' => 'Custom dimensions', 'value' => 'Available per project'],
        ]);

        $this->seedCollection('white-oak-series', [
            10 => ['label' => 'Finishes available', 'value' => 'Curated architectural tones'],
            20 => ['label' => 'Process', 'value' => 'Naturally dried — never UV-cured'],
            30 => ['label' => 'Material selections', 'value' => 'Select · Balanced · Character'],
            40 => ['label' => 'Continuity across surfaces', 'value' => 'Same finish across planks, patterns, walls, and stairs'],
        ]);

        $this->seedCollection('geometric-inlays', [
            10 => ['label' => 'Materials', 'value' => 'Metal · Glass · Stone · Precisely integrated'],
            20 => ['label' => 'Base wood', 'value' => 'European Oak selected for tonal continuity'],
            30 => ['label' => 'Design', 'value' => 'Custom per project'],
            40 => ['label' => 'Tolerances', 'value' => 'Precision-fit for exact alignment'],
            50 => ['label' => 'Production', 'value' => 'Per project · 10–12 weeks'],
        ]);
    }

    private function seedCollection(string $slug, array $items): void
    {
        $collection = Collection::query()->where('slug', $slug)->first();

        if (! $collection) {
            return;
        }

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
