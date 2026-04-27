<?php

namespace Database\Seeders;

use App\Models\AboutStoryParagraph;
use Illuminate\Database\Seeder;

class AboutStoryParagraphSeeder extends Seeder
{
    public function run(): void
    {
        $paragraphs = [
            10 => [
                'en' => 'Most wood floors are designed for installation day. They appear perfect in the showroom, yet over time the surface breaks down, scratches turn white, and the material no longer reflects the quality of the interior it was meant to define.',
                'it' => 'La maggior parte dei pavimenti in legno e progettata per il giorno dell’installazione. Appare perfetta nello showroom, ma col tempo la superficie si deteriora, i graffi diventano bianchi e il materiale non riflette piu la qualita dell’interno che doveva definire.',
                'ru' => 'Большинство деревянных полов рассчитано на день установки. В шоуруме они выглядят безупречно, но со временем поверхность разрушается, царапины белеют, и материал уже не отражает качество интерьера, которое должен был определять.',
            ],
            20 => [
                'en' => 'Tavolato Veneto was built around a different standard: long-term material performance.',
                'it' => 'Tavolato Veneto nasce da uno standard diverso: la performance del materiale nel lungo periodo.',
                'ru' => 'Tavolato Veneto создавался вокруг иного стандарта: долгосрочной работы материала.',
            ],
            30 => [
                'en' => "Our naturally dried finishing process takes up to 36 hours-an unhurried approach that allows the protective system to integrate within the wood fiber.\nNo forced UV curing. No artificial surface film.",
                'it' => "Il nostro processo di finitura a essiccazione naturale richiede fino a 36 ore: un approccio senza fretta che consente al sistema protettivo di integrarsi nella fibra del legno.\nNessuna polimerizzazione UV forzata. Nessun film superficiale artificiale.",
                'ru' => "Наш процесс естественной сушки финишного покрытия занимает до 36 часов - это неторопливый подход, который позволяет защитной системе интегрироваться в волокно древесины.\nНикакого принудительного UV-отверждения. Никакой искусственной поверхностной пленки.",
            ],
            40 => [
                'en' => 'The result is a surface that maintains a consistent appearance over time-resisting stains, softening wear, and reducing callbacks.',
                'it' => 'Il risultato e una superficie che mantiene un aspetto coerente nel tempo, resiste alle macchie, attenua l’usura e riduce i richiami.',
                'ru' => 'В результате получается поверхность, которая сохраняет стабильный внешний вид со временем, противостоит пятнам, смягчает следы износа и сокращает количество рекламаций.',
            ],
            50 => [
                'en' => "Every plank is precision-milled in Veneto and finished through a controlled, multi-step process rooted in Venetian tradition.\nSapwood-free European oak is selected for tonal consistency across the entire project.",
                'it' => "Ogni plancia e fresata con precisione in Veneto e rifinita attraverso un processo controllato, articolato in piu fasi e radicato nella tradizione veneziana.\nIl rovere europeo privo di alburno viene selezionato per garantire coerenza tonale in tutto il progetto.",
                'ru' => "Каждая доска точно фрезеруется в Венето и проходит контролируемый многоэтапный процесс отделки, укорененный в венецианской традиции.\nЕвропейский дуб без заболони отбирается для тональной согласованности по всему проекту.",
            ],
        ];

        foreach ($paragraphs as $sortOrder => $body) {
            AboutStoryParagraph::query()->firstOrCreate(
                ['sort_order' => $sortOrder],
                ['body' => $body, 'is_visible' => true],
            );
        }
    }
}
