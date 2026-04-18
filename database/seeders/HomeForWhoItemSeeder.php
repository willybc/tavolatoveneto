<?php

namespace Database\Seeders;

use App\Models\HomeForWhoItem;
use Illuminate\Database\Seeder;

class HomeForWhoItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'display_number' => '01',
                'title' => [
                    'en' => "Material\nPerformance",
                    'it' => "Prestazioni\ndel materiale",
                    'ru' => "Стабильность\nматериала",
                ],
                'body' => [
                    'en' => "Naturally dried wood designed to stabilize over time.\nThe finish becomes part of the material itself - not a surface layer that wears away.",
                    'it' => "Legno essiccato naturalmente e progettato per stabilizzarsi nel tempo.\nLa finitura diventa parte del materiale stesso, non uno strato superficiale che si consuma.",
                    'ru' => "Древесина естественной сушки, созданная для стабильности со временем.\nПокрытие становится частью самого материала, а не поверхностным слоем, который стирается.",
                ],
                'bullets' => [
                    'en' => [
                        'No forced curing processes',
                        'Predictable long-term behavior',
                        'Suitable for demanding environments',
                    ],
                    'it' => [
                        'Nessun processo di polimerizzazione forzata',
                        'Comportamento prevedibile nel lungo periodo',
                        'Adatto ad ambienti esigenti',
                    ],
                    'ru' => [
                        'Без принудительных процессов отверждения',
                        'Предсказуемое поведение в долгосрочной перспективе',
                        'Подходит для требовательных интерьеров',
                    ],
                ],
                'cta_label' => [
                    'en' => 'How we work with designers',
                    'it' => 'Come lavoriamo con i designer',
                    'ru' => 'Как мы работаем с дизайнерами',
                ],
                'sort_order' => 10,
            ],
            [
                'display_number' => '02',
                'title' => [
                    'en' => "Architectural\nSpecification",
                    'it' => "Specifiche\narchitettoniche",
                    'ru' => "Архитектурная\nспецификация",
                ],
                'body' => [
                    'en' => 'Engineered for precision across complex applications.',
                    'it' => 'Progettato per precisione in applicazioni complesse.',
                    'ru' => 'Разработано для точности в сложных применениях.',
                ],
                'bullets' => [
                    'en' => [
                        '4.5 mm European oak wear layer',
                        'Compatible across planks, patterns, and vertical surfaces',
                        'Custom formats and dimensions available',
                    ],
                    'it' => [
                        'Strato nobile in rovere europeo da 4.5 mm',
                        'Compatibile con listoni, motivi e superfici verticali',
                        'Formati e dimensioni personalizzate disponibili',
                    ],
                    'ru' => [
                        'Верхний слой европейского дуба 4.5 мм',
                        'Совместимо с досками, узорами и вертикальными поверхностями',
                        'Доступны индивидуальные форматы и размеры',
                    ],
                ],
                'cta_label' => [
                    'en' => 'How we work with builders',
                    'it' => 'Come lavoriamo con i costruttori',
                    'ru' => 'Как мы работаем со строителями',
                ],
                'sort_order' => 20,
            ],
            [
                'display_number' => '03',
                'title' => [
                    'en' => "Controlled\nProduction",
                    'it' => "Produzione\ncontrollata",
                    'ru' => "Контролируемое\nпроизводство",
                ],
                'body' => [
                    'en' => 'Every project is produced with control from start to finish.',
                    'it' => 'Ogni progetto viene prodotto con controllo dall’inizio alla fine.',
                    'ru' => 'Каждый проект производится под контролем от начала до конца.',
                ],
                'bullets' => [
                    'en' => [
                        'Selected grading with no sapwood',
                        'Consistent tone within each batch',
                        'Produced per project in Italy',
                    ],
                    'it' => [
                        'Selezione con assenza di alburno',
                        'Tono coerente all’interno di ogni lotto',
                        'Prodotto per progetto in Italia',
                    ],
                    'ru' => [
                        'Отбор древесины без заболони',
                        'Стабильный тон внутри каждой партии',
                        'Производится под проект в Италии',
                    ],
                ],
                'cta_label' => [
                    'en' => 'Become a dealer',
                    'it' => 'Diventa dealer',
                    'ru' => 'Стать дилером',
                ],
                'sort_order' => 30,
            ],
        ];

        foreach ($items as $item) {
            HomeForWhoItem::query()->firstOrCreate(
                ['sort_order' => $item['sort_order']],
                [...$item, 'cta_url' => '#trade', 'is_visible' => true],
            );
        }
    }
}
