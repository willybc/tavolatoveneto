<?php

namespace Database\Seeders;

use App\Models\HomeTradeAccess;
use Illuminate\Database\Seeder;

class HomeTradeAccessSeeder extends Seeder
{
    public function run(): void
    {
        HomeTradeAccess::query()->firstOrCreate([], [
            'eyebrow' => [
                'en' => 'Trade access',
                'it' => 'Accesso trade',
                'ru' => 'Trade-доступ',
            ],
            'headline_prefix' => [
                'en' => 'Built for those who ',
                'it' => 'Creato per chi ',
                'ru' => 'Создано для тех, кто ',
            ],
            'headline_emphasis' => [
                'en' => 'specify',
                'it' => 'specifica',
                'ru' => 'специфицирует',
            ],
            'headline_suffix' => [
                'en' => '-not shop.',
                'it' => ', non per chi acquista a catalogo.',
                'ru' => ', а не просто покупает.',
            ],
            'body' => [
                'en' => 'Tavolato Veneto works directly with designers, architects, and builders as a material partner for high-end interiors. We focus on reducing risk through control, consistency, and long-term performance.',
                'it' => 'Tavolato Veneto lavora direttamente con designer, architetti e costruttori come partner materico per interni di alta gamma. Ci concentriamo sulla riduzione del rischio attraverso controllo, coerenza e prestazioni nel lungo periodo.',
                'ru' => 'Tavolato Veneto работает напрямую с дизайнерами, архитекторами и строителями как материальный партнер для премиальных интерьеров. Мы снижаем риски через контроль, стабильность и долгосрочную эксплуатацию.',
            ],
            'items' => [
                'en' => [
                    'Custom formats and dimensions',
                    'Controlled tone across every element',
                    '10-12 week production timeline',
                    'Technical specification support',
                    'Samples available upon request',
                ],
                'it' => [
                    'Formati e dimensioni personalizzate',
                    'Tono controllato in ogni elemento',
                    'Tempi di produzione di 10-12 settimane',
                    'Supporto alle specifiche tecniche',
                    'Campioni disponibili su richiesta',
                ],
                'ru' => [
                    'Индивидуальные форматы и размеры',
                    'Контролируемый тон каждого элемента',
                    'Производственный срок 10-12 недель',
                    'Поддержка технической спецификации',
                    'Образцы доступны по запросу',
                ],
            ],
            'cta_label' => [
                'en' => 'Request trade access',
                'it' => 'Richiedi accesso trade',
                'ru' => 'Запросить trade-доступ',
            ],
            'cta_url' => '#contact',
        ]);
    }
}
