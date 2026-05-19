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
                    'en' => "Naturally dried wood floors\nDesigned for predictable\nlong term performance.\nThe finish integrates into the material itself— not a surface layer that wears away.",
                    'it' => "Pavimenti in legno essiccato naturalmente\nProgettati per prestazioni prevedibili nel lungo periodo.\nLa finitura si integra nel materiale stesso, non e uno strato superficiale che si consuma.",
                    'ru' => "Деревянные полы естественной сушки\nСозданы для предсказуемых долгосрочных характеристик.\nПокрытие интегрируется в сам материал, а не остается поверхностным слоем, который стирается.",
                ],
                'bullets' => [
                    'en' => [
                        'Stable color and performance over time',
                        'Greater resistance to staining and daily use',
                        'Suitable for demanding residential environments',
                    ],
                    'it' => [
                        'Colore e prestazioni stabili nel tempo',
                        'Maggiore resistenza a macchie e uso quotidiano',
                        'Adatto ad ambienti residenziali esigenti',
                    ],
                    'ru' => [
                        'Стабильный цвет и характеристики со временем',
                        'Повышенная стойкость к пятнам и ежедневному использованию',
                        'Подходит для требовательных жилых интерьеров',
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
                        'Precision milling for tighter joints and minimal gaps',
                        'Compatible across planks, patterns, and vertical surfaces',
                        'Custom formats and dimensions available',
                    ],
                    'it' => [
                        'Lavorazione di precisione per giunti piu stretti e fughe minime',
                        'Compatibile con listoni, motivi e superfici verticali',
                        'Formati e dimensioni personalizzate disponibili',
                    ],
                    'ru' => [
                        'Точная фрезеровка для более плотных соединений и минимальных зазоров',
                        'Совместимо с досками, узорами и вертикальными поверхностями',
                        'Доступны индивидуальные форматы и размеры',
                    ],
                ],
                'cta_label' => [
                    'en' => "How we work with\nbuilders",
                    'it' => "Come lavoriamo con i\ncostruttori",
                    'ru' => "Как мы работаем со\nстроителями",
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
                        'Controlled tone within each batch',
                        'Produced per project in Italy',
                    ],
                    'it' => [
                        'Selezione con assenza di alburno',
                        'Tono controllato all’interno di ogni lotto',
                        'Prodotto per progetto in Italia',
                    ],
                    'ru' => [
                        'Отбор древесины без заболони',
                        'Контролируемый тон внутри каждой партии',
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
            $ctaUrl = in_array($item['display_number'], ['01', '02'], true)
                ? '/trade'
                : '/contact';

            HomeForWhoItem::query()->updateOrCreate(
                ['sort_order' => $item['sort_order']],
                [...$item, 'cta_url' => $ctaUrl, 'is_visible' => true],
            );
        }
    }
}
