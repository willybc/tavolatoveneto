<?php

namespace Database\Seeders;

use App\Models\CollectionPage;
use App\Models\CollectionSpecificationItem;
use Illuminate\Database\Seeder;

class CollectionSpecificationItemSeeder extends Seeder
{
    public function run(): void
    {
        $collectionPage = CollectionPage::query()->first();

        if (! $collectionPage) {
            return;
        }

        $items = [
            [
                'label' => ['en' => 'Same oak · Same finish · Same production run', 'it' => 'Stesso rovere · Stessa finitura · Stesso lotto produttivo', 'ru' => 'Тот же дуб · Та же отделка · Та же производственная партия'],
                'value' => ['en' => null, 'it' => null, 'ru' => null],
            ],
            [
                'label' => ['en' => 'Custom formats and dimensions on request', 'it' => 'Formati e dimensioni personalizzati su richiesta', 'ru' => 'Индивидуальные форматы и размеры по запросу'],
                'value' => ['en' => null, 'it' => null, 'ru' => null],
            ],
            [
                'label' => ['en' => '10-12 week production timeline', 'it' => 'Tempistiche produttive 10-12 settimane', 'ru' => 'Срок производства 10-12 недель'],
                'value' => ['en' => null, 'it' => null, 'ru' => null],
            ],
            [
                'label' => ['en' => 'CARB Phase 2 · FSC Certified · Made in Veneto', 'it' => 'CARB Phase 2 · FSC Certified · Made in Veneto', 'ru' => 'CARB Phase 2 · FSC Certified · Made in Veneto'],
                'value' => ['en' => null, 'it' => null, 'ru' => null],
            ],
        ];

        $sortOrders = collect($items)
            ->keys()
            ->map(fn (int $index): int => ($index + 1) * 10)
            ->all();

        CollectionSpecificationItem::query()
            ->whereBelongsTo($collectionPage, 'page')
            ->whereNotIn('sort_order', $sortOrders)
            ->update(['is_visible' => false]);

        foreach ($items as $index => $item) {
            CollectionSpecificationItem::query()->updateOrCreate(
                [
                    'collection_page_id' => $collectionPage->id,
                    'sort_order' => ($index + 1) * 10,
                ],
                [
                    ...$item,
                    'is_visible' => true,
                ],
            );
        }
    }
}
