<?php

namespace Database\Seeders;

use App\Models\TradeOfferItem;
use Illuminate\Database\Seeder;

class TradeOfferItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            10 => [
                'title' => [
                    'en' => 'Custom formats and dimensions',
                    'it' => 'Formati e dimensioni personalizzati',
                    'ru' => 'Индивидуальные форматы и размеры',
                ],
                'body' => [
                    'en' => 'Produced to exact project specifications',
                    'it' => 'Prodotti secondo le specifiche esatte del progetto',
                    'ru' => 'Производство точно по спецификациям проекта',
                ],
            ],
            20 => [
                'title' => [
                    'en' => 'Controlled tone across every element',
                    'it' => 'Coerenza tonale in ogni elemento',
                    'ru' => 'Контролируемый тон во всех элементах',
                ],
                'body' => [
                    'en' => 'Single-batch consistency across floors, stairs, and wall applications',
                    'it' => 'Continuita di lotto unico tra pavimenti, scale e applicazioni a parete',
                    'ru' => 'Согласованность одной партии для полов, лестниц и стеновых применений',
                ],
            ],
            30 => [
                'title' => [
                    'en' => 'Specification-level production timeline',
                    'it' => 'Tempistiche produttive da specifica',
                    'ru' => 'Производственные сроки уровня спецификации',
                ],
                'body' => [
                    'en' => '10-12 week coordinated production',
                    'it' => 'Produzione coordinata in 10-12 settimane',
                    'ru' => 'Скоординированное производство 10-12 недель',
                ],
            ],
            40 => [
                'title' => [
                    'en' => 'Technical specification support',
                    'it' => 'Supporto tecnico di specifica',
                    'ru' => 'Техническая поддержка спецификации',
                ],
                'body' => [
                    'en' => 'Full documentation for every project',
                    'it' => 'Documentazione completa per ogni progetto',
                    'ru' => 'Полный комплект документации для каждого проекта',
                ],
            ],
            50 => [
                'title' => [
                    'en' => 'Architectural material samples',
                    'it' => 'Campioni materici architettonici',
                    'ru' => 'Архитектурные образцы материала',
                ],
                'body' => [
                    'en' => 'Available upon request',
                    'it' => 'Disponibili su richiesta',
                    'ru' => 'Доступны по запросу',
                ],
            ],
        ];

        foreach ($items as $sortOrder => $item) {
            TradeOfferItem::query()->firstOrCreate(
                ['sort_order' => $sortOrder],
                [...$item, 'is_visible' => true],
            );
        }
    }
}
