<?php

namespace Database\Seeders;

use App\Models\HomeMaterial;
use Illuminate\Database\Seeder;

class HomeMaterialSeeder extends Seeder
{
    public function run(): void
    {
        HomeMaterial::query()->updateOrCreate([], [
            'headline' => [
                'en' => 'One material. Every surface.',
                'it' => 'Un materiale. Ogni superficie.',
                'ru' => 'Один материал. Любая поверхность.',
            ],
            'body' => [
                'en' => 'Produced from the same batch and finish for complete visual continuity across every element.',
                'it' => 'Prodotto dallo stesso lotto e con la stessa finitura per una continuita visiva completa in ogni elemento.',
                'ru' => 'Производится из одной партии и с одним покрытием для полной визуальной непрерывности каждого элемента.',
            ],
        ]);
    }
}
