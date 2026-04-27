<?php

namespace Database\Seeders;

use App\Models\AboutQuote;
use Illuminate\Database\Seeder;

class AboutQuoteSeeder extends Seeder
{
    public function run(): void
    {
        AboutQuote::query()->firstOrCreate(
            ['id' => 1],
            [
                'start_text' => [
                    'en' => '"We focus on how materials age ',
                    'it' => '"Ci concentriamo su come i materiali invecchiano ',
                    'ru' => '"Мы думаем о том, как материалы стареют ',
                ],
                'highlight_text' => [
                    'en' => 'over time',
                    'it' => 'nel tempo',
                    'ru' => 'со временем',
                ],
                'end_text' => [
                    'en' => ",\nnot just how they look on installation day.”",
                    'it' => ",\nnon solo su come appaiono il giorno dell’installazione.”",
                    'ru' => ",\nа не только о том, как они выглядят в день установки.”",
                ],
                'is_visible' => true,
            ],
        );
    }
}
