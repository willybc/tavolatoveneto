<?php

namespace Database\Seeders;

use App\Models\TradeStoryParagraph;
use Illuminate\Database\Seeder;

class TradeStoryParagraphSeeder extends Seeder
{
    public function run(): void
    {
        $paragraphs = [
            10 => [
                'en' => 'Tavolato Veneto is not a flooring retailer.',
                'it' => 'Tavolato Veneto non e un rivenditore di pavimenti.',
                'ru' => 'Tavolato Veneto - не розничный продавец напольных покрытий.',
            ],
            20 => [
                'en' => 'We work with designers, architects, and builders who require control - over material, finish, and long-term performance.',
                'it' => 'Lavoriamo con designer, architetti e costruttori che richiedono controllo: sul materiale, sulla finitura e sulle prestazioni nel lungo periodo.',
                'ru' => 'Мы работаем с дизайнерами, архитекторами и застройщиками, которым нужен контроль - над материалом, отделкой и долгосрочной эксплуатацией.',
            ],
            30 => [
                'en' => 'Every project is approached as a complete system-not a product selection. Custom formats and single-batch production ensure consistency across the entire installation.',
                'it' => 'Ogni progetto viene affrontato come un sistema completo, non come una selezione di prodotto. Formati personalizzati e produzione in lotto unico garantiscono coerenza in tutta l’installazione.',
                'ru' => 'Каждый проект рассматривается как целостная система, а не как выбор продукта. Индивидуальные форматы и производство одной партией обеспечивают согласованность по всей инсталляции.',
            ],
        ];

        foreach ($paragraphs as $sortOrder => $body) {
            TradeStoryParagraph::query()->firstOrCreate(
                ['sort_order' => $sortOrder],
                ['trade_story_id' => 1, 'body' => $body, 'is_visible' => true],
            );
        }
    }
}
