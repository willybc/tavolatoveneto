<?php

namespace Database\Seeders;

use App\Models\HomeCollection;
use Illuminate\Database\Seeder;

class HomeCollectionSeeder extends Seeder
{
    public function run(): void
    {
        HomeCollection::query()->firstOrCreate([], [
            'eyebrow' => [
                'en' => 'Collections',
                'it' => 'Collezioni',
                'ru' => 'Коллекции',
            ],
            'cta_label' => [
                'en' => 'Explore the design catalog',
                'it' => 'Esplora il catalogo design',
                'ru' => 'Открыть дизайн-каталог',
            ],
            'cta_url' => '#collections',
        ]);
    }
}
