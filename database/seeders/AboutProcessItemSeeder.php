<?php

namespace Database\Seeders;

use App\Models\AboutProcessItem;
use Illuminate\Database\Seeder;

class AboutProcessItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            10 => [
                'display_number' => '01',
                'title' => ['en' => "Oak\nselection", 'it' => "Selezione\ndel rovere", 'ru' => "Отбор\nдуба"],
                'body' => [
                    'en' => "Sapwood-free European oak selected for consistency in tone and structural integrity.\nEach plank matched within the same batch.",
                    'it' => "Rovere europeo senza alburno selezionato per coerenza tonale e integrita strutturale.\nOgni plancia viene abbinata all’interno dello stesso lotto.",
                    'ru' => "Европейский дуб без заболони отбирается для тональной согласованности и структурной стабильности.\nКаждая доска подбирается в рамках одной партии.",
                ],
            ],
            20 => [
                'display_number' => '02',
                'title' => ['en' => "Precision\nmilling", 'it' => "Fresatura\ndi precisione", 'ru' => "Точная\nфрезеровка"],
                'body' => [
                    'en' => "Advanced milling technologies ensure exact tolerances, installation clarity, and long-term stability.\nCompatible across all formats and applications.",
                    'it' => "Tecnologie di fresatura avanzate garantiscono tolleranze esatte, chiarezza in posa e stabilita nel lungo periodo.\nCompatibile con tutti i formati e le applicazioni.",
                    'ru' => "Передовые технологии фрезеровки обеспечивают точные допуски, ясность монтажа и долгосрочную стабильность.\nСовместимо со всеми форматами и применениями.",
                ],
            ],
            30 => [
                'display_number' => '03',
                'title' => ['en' => "Natural dry\nfinishing", 'it' => "Finitura a\nessiccazione naturale", 'ru' => "Естественная\nсушка покрытия"],
                'body' => [
                    'en' => "A slow, 36-hour drying process allows the protective system to integrate into the wood fiber.\nNot UV-cured. No artificial surface film.",
                    'it' => "Un lento processo di essiccazione di 36 ore consente al sistema protettivo di integrarsi nella fibra del legno.\nNon polimerizzato UV. Nessun film superficiale artificiale.",
                    'ru' => "Медленный 36-часовой процесс сушки позволяет защитной системе интегрироваться в волокно древесины.\nБез UV-отверждения. Без искусственной поверхностной пленки.",
                ],
            ],
            40 => [
                'display_number' => '04',
                'title' => ['en' => "Single-batch\ndelivery", 'it' => "Consegna da\nlotto unico", 'ru' => "Поставка из\nодной партии"],
                'body' => [
                    'en' => "Planks, stair treads, and wall panels produced from the same batch and finish.\nComplete chromatic continuity across the entire project.\nTypical production timeline: 10-12 weeks.",
                    'it' => "Plance, pedate e pannelli parete prodotti dallo stesso lotto e con la stessa finitura.\nContinuita cromatica completa in tutto il progetto.\nTempi di produzione tipici: 10-12 settimane.",
                    'ru' => "Доски, ступени и стеновые панели производятся из одной партии и с одной отделкой.\nПолная хроматическая непрерывность по всему проекту.\nТипичный срок производства: 10-12 недель.",
                ],
            ],
        ];

        foreach ($items as $sortOrder => $item) {
            AboutProcessItem::query()->firstOrCreate(
                ['sort_order' => $sortOrder],
                [...$item, 'is_visible' => true],
            );
        }
    }
}
