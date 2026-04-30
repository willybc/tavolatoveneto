<?php

namespace Database\Seeders;

use App\Models\TradeSystemItem;
use Illuminate\Database\Seeder;

class TradeSystemItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            10 => [
                'display_number' => '01',
                'title' => ['en' => "Material\nPerformance", 'it' => "Prestazioni\ndel materiale", 'ru' => "Стабильность\nматериала"],
                'body' => [
                    'en' => "Naturally dried wood designed to stabilize over time.\nThe finish becomes part of the material itself-not a layer applied to its surface.",
                    'it' => "Legno essiccato naturalmente e progettato per stabilizzarsi nel tempo.\nLa finitura diventa parte del materiale stesso, non uno strato applicato in superficie.",
                    'ru' => "Древесина с естественной сушкой, рассчитанная на стабилизацию со временем.\nФиниш становится частью самого материала, а не слоем, нанесенным на поверхность.",
                ],
                'bullets' => [
                    'en' => ['Consistent appearance over time', 'Greater resistance to staining and daily use', 'Suitable for demanding residential and coastal environments'],
                    'it' => ['Aspetto coerente nel tempo', 'Maggiore resistenza a macchie e uso quotidiano', 'Adatto ad ambienti residenziali e costieri esigenti'],
                    'ru' => ['Стабильный внешний вид со временем', 'Повышенная стойкость к пятнам и ежедневной эксплуатации', 'Подходит для требовательных жилых и прибрежных интерьеров'],
                ],
            ],
            20 => [
                'display_number' => '02',
                'title' => ['en' => "Architectural\nSpecification", 'it' => "Specifica\narchitettonica", 'ru' => "Архитектурная\nспецификация"],
                'body' => [
                    'en' => 'Engineered for precision across complex applications.',
                    'it' => 'Progettato per garantire precisione in applicazioni complesse.',
                    'ru' => 'Разработано для точности в сложных применениях.',
                ],
                'bullets' => [
                    'en' => ['Precision milling for tight joints and minimal visual interruption', 'Continuity across planks, patterns, stair treads, and vertical surfaces', 'Custom formats and dimensions available'],
                    'it' => ['Fresatura di precisione per giunti stretti e minima interruzione visiva', 'Continuita tra listoni, motivi, pedate e superfici verticali', 'Formati e dimensioni personalizzati disponibili'],
                    'ru' => ['Точная фрезеровка для плотных стыков и минимального визуального разрыва', 'Непрерывность между досками, узорами, ступенями и вертикальными поверхностями', 'Доступны индивидуальные форматы и размеры'],
                ],
            ],
            30 => [
                'display_number' => '03',
                'title' => ['en' => 'Controlled Production', 'it' => 'Produzione controllata', 'ru' => 'Контролируемое производство'],
                'body' => [
                    'en' => 'Every project is produced with control from start to finish.',
                    'it' => 'Ogni progetto viene prodotto con controllo dall’inizio alla fine.',
                    'ru' => 'Каждый проект производится под полным контролем от начала до конца.',
                ],
                'bullets' => [
                    'en' => ['Sapwood-free grading for tonal consistency', 'Controlled color within each batch', 'Produced per project in Italy for finish and material continuity'],
                    'it' => ['Selezione senza alburno per coerenza tonale', 'Colore controllato in ogni lotto', 'Prodotto per progetto in Italia per continuita di finitura e materiale'],
                    'ru' => ['Сортировка без заболони для тональной согласованности', 'Контролируемый цвет в каждой партии', 'Производится под проект в Италии для непрерывности материала и отделки'],
                ],
            ],
        ];

        foreach ($items as $sortOrder => $item) {
            TradeSystemItem::query()->firstOrCreate(
                ['sort_order' => $sortOrder],
                [...$item, 'trade_system_id' => 1, 'is_visible' => true],
            );
        }
    }
}
