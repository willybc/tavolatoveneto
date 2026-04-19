<?php

namespace Database\Seeders;

use App\Models\HomePhrase;
use Illuminate\Database\Seeder;

class HomePhraseSeeder extends Seeder
{
    public function run(): void
    {
        $phrases = [
            [
                'placement' => 'intro',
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
                    'en' => ', not just how they look on installation day."',
                    'it' => ', non solo su come appaiono il giorno dell’installazione."',
                    'ru' => ', а не только о том, как они выглядят в день установки."',
                ],
                'sort_order' => 10,
            ],
            [
                'placement' => 'closing',
                'eyebrow' => [
                    'en' => 'Tavolato Veneto',
                    'it' => 'Tavolato Veneto',
                    'ru' => 'Tavolato Veneto',
                ],
                'highlight_text' => [
                    'en' => 'reputation',
                    'it' => 'reputazione',
                    'ru' => 'репутацию',
                ],
                'headline_first' => [
                    'en' => 'A wood floor',
                    'it' => 'Un pavimento in legno',
                    'ru' => 'Деревянный пол',
                ],
                'headline_second' => [
                    'en' => 'that protects',
                    'it' => 'che protegge',
                    'ru' => 'который защищает',
                ],
                'headline_third_prefix' => [
                    'en' => 'your ',
                    'it' => 'la tua ',
                    'ru' => 'вашу ',
                ],
                'note_first' => [
                    'en' => 'Made in Italy',
                    'it' => 'Realizzato in Italia',
                    'ru' => 'Сделано в Италии',
                ],
                'note_second' => [
                    'en' => 'Precision-milled.',
                    'it' => 'Lavorato con precisione.',
                    'ru' => 'Точная обработка.',
                ],
                'note_third' => [
                    'en' => 'Naturally finished.',
                    'it' => 'Finitura naturale.',
                    'ru' => 'Естественное покрытие.',
                ],
                'sort_order' => 20,
            ],
        ];

        foreach ($phrases as $phrase) {
            HomePhrase::query()->firstOrCreate(
                ['placement' => $phrase['placement']],
                [...$phrase, 'is_visible' => true],
            );
        }
    }
}
