<?php

namespace Database\Seeders;

use App\Models\HomeMaterial;
use Illuminate\Database\Seeder;

class HomeMaterialSeeder extends Seeder
{
    public function run(): void
    {
        HomeMaterial::query()->firstOrCreate([], [
            'headline' => [
                'en' => 'One material. Every surface.',
                'it' => 'Un materiale. Ogni superficie.',
                'ru' => 'Один материал. Любая поверхность.',
            ],
            'body' => [
                'en' => "Produced from the same batch and finish for complete visual continuity.\nNo variation. No approximation. Just precision across every element of the project.",
                'it' => "Prodotto dallo stesso lotto e con la stessa finitura per una continuita visiva completa.\nNessuna variazione. Nessuna approssimazione. Solo precisione in ogni elemento del progetto.",
                'ru' => "Производится из одной партии и с одним покрытием для полной визуальной непрерывности.\nБез расхождений. Без приблизительности. Только точность в каждом элементе проекта.",
            ],
        ]);
    }
}
