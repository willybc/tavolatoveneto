<?php

namespace Database\Seeders;

use App\Models\HomeFinish;
use Illuminate\Database\Seeder;

class HomeFinishSeeder extends Seeder
{
    public function run(): void
    {
        HomeFinish::query()->firstOrCreate([], [
            'eyebrow' => [
                'en' => 'The Finish',
                'it' => 'La finitura',
                'ru' => 'Покрытие',
            ],
            'headline_first' => [
                'en' => 'Naturally',
                'it' => 'Legno',
                'ru' => 'Древесина',
            ],
            'headline_emphasis' => [
                'en' => 'dried',
                'it' => 'essiccato',
                'ru' => 'естественной',
            ],
            'headline_rest' => [
                'en' => 'wood designed to stabilize over time.',
                'it' => 'naturalmente e progettato per stabilizzarsi nel tempo.',
                'ru' => 'сушки, созданная для стабильности со временем.',
            ],
            'body' => [
                'en' => "The finish becomes part of the material itself-\nnot a surface layer that wears away.",
                'it' => "La finitura diventa parte del materiale stesso,\nnon uno strato superficiale che si consuma.",
                'ru' => "Покрытие становится частью самого материала,\nа не поверхностным слоем, который стирается.",
            ],
            'features' => [
                'en' => [
                    'Naturally dried - not UV-cured',
                    'No artificial surface film',
                    'Predictable long-term performance',
                    'Suitable for demanding environments',
                ],
                'it' => [
                    'Essiccato naturalmente, non polimerizzato UV',
                    'Nessuna pellicola superficiale artificiale',
                    'Prestazioni prevedibili nel lungo periodo',
                    'Adatto ad ambienti esigenti',
                ],
                'ru' => [
                    'Естественная сушка, без UV-отверждения',
                    'Без искусственной поверхностной пленки',
                    'Предсказуемая долгосрочная эксплуатация',
                    'Подходит для требовательных интерьеров',
                ],
            ],
        ]);
    }
}
