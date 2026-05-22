<?php

namespace Database\Seeders;

use App\Models\TradeAccess;
use Illuminate\Database\Seeder;

class TradeAccessSeeder extends Seeder
{
    public function run(): void
    {
        TradeAccess::query()->firstOrCreate(
            ['id' => 1],
            [
                'eyebrow' => [
                    'en' => 'Trade access',
                    'it' => 'Trade access',
                    'ru' => 'Trade access',
                ],
                'headline_prefix' => [
                    'en' => "Built for those\nwho ",
                    'it' => "Pensato per chi\n",
                    'ru' => "Создано для тех,\nкто ",
                ],
                'headline_emphasis' => [
                    'en' => 'specify',
                    'it' => 'specifica',
                    'ru' => 'специфицирует',
                ],
                'headline_suffix' => [
                    'en' => "—\nnot shop.",
                    'it' => "—\nnon per chi acquista.",
                    'ru' => "—\nа не покупает.",
                ],
                'paragraph_one' => [
                    'en' => 'Access is structured for design professionals working on high-end residential projects.',
                    'it' => 'L’accesso e strutturato per professionisti del design che lavorano su progetti residenziali di alta gamma.',
                    'ru' => 'Доступ организован для специалистов по дизайну, работающих над премиальными жилыми проектами.',
                ],
                'paragraph_two' => [
                    'en' => 'We operate as a material partner within the specification process- supporting design intent, reducing risk, and ensuring long-term performance.',
                    'it' => 'Operiamo come partner di materiale all’interno del processo di specifica, supportando l’intento progettuale, riducendo il rischio e garantendo prestazioni nel lungo periodo.',
                    'ru' => 'Мы выступаем как партнер по материалу внутри процесса спецификации, поддерживая проектный замысел, снижая риски и обеспечивая долгосрочную эксплуатацию.',
                ],
                'offer_eyebrow' => [
                    'en' => 'What we offer',
                    'it' => 'Cosa offriamo',
                    'ru' => 'Что мы предлагаем',
                ],
                'is_visible' => true,
            ],
        );
    }
}
