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

        $items = $collectionPage->specifications ?: [
            [
                'label' => ['en' => 'Drying process', 'it' => 'Processo di essiccazione', 'ru' => 'Процесс сушки'],
                'value' => ['en' => 'Natural dry — 36 hours', 'it' => 'Essiccazione naturale — 36 ore', 'ru' => 'Естественная сушка — 36 часов'],
            ],
            [
                'label' => ['en' => 'Surface treatment', 'it' => 'Trattamento superficie', 'ru' => 'Обработка поверхности'],
                'value' => ['en' => 'Integrated, not surface-applied', 'it' => 'Integrato, non applicato in superficie', 'ru' => 'Интегрированная, не поверхностная'],
            ],
            [
                'label' => ['en' => 'Origin', 'it' => 'Origine', 'ru' => 'Происхождение'],
                'value' => ['en' => '100% crafted in Veneto, Italy', 'it' => '100% realizzato in Veneto, Italia', 'ru' => '100% изготовлено в Венето, Италия'],
            ],
            [
                'label' => ['en' => 'Grading', 'it' => 'Selezione', 'ru' => 'Сортировка'],
                'value' => ['en' => 'Sapwood-free European oak selection', 'it' => 'Rovere europeo senza alburno', 'ru' => 'Европейский дуб без заболони'],
            ],
            [
                'label' => ['en' => 'Production', 'it' => 'Produzione', 'ru' => 'Производство'],
                'value' => ['en' => 'Per project · 10-12 week timeline', 'it' => 'Per progetto · tempistiche 10-12 settimane', 'ru' => 'Под проект · срок 10-12 недель'],
            ],
            [
                'label' => ['en' => 'Certification', 'it' => 'Certificazione', 'ru' => 'Сертификация'],
                'value' => ['en' => 'CARB Phase 2 Certified', 'it' => 'CARB Phase 2 Certified', 'ru' => 'CARB Phase 2 Certified'],
            ],
            [
                'label' => ['en' => 'Custom formats', 'it' => 'Formati personalizzati', 'ru' => 'Индивидуальные форматы'],
                'value' => ['en' => 'Available on request', 'it' => 'Disponibili su richiesta', 'ru' => 'Доступны по запросу'],
            ],
        ];

        foreach ($items as $index => $item) {
            CollectionSpecificationItem::query()->firstOrCreate(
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
