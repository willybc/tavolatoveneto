<?php

namespace Database\Seeders;

use App\Models\HomeApplication;
use Illuminate\Database\Seeder;

class HomeApplicationSeeder extends Seeder
{
    public function run(): void
    {
        HomeApplication::query()->updateOrCreate(['id' => 1], [
            'eyebrow' => [
                'en' => 'Applications',
                'it' => 'Applicazioni',
                'ru' => 'Применения',
            ],
            'cta_label' => [
                'en' => 'Request samples',
                'it' => 'Richiedi campioni',
                'ru' => 'Запросить образцы',
            ],
            'cta_url' => '/request-samples',
        ]);
    }
}
