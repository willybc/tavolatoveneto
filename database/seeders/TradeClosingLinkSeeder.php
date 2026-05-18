<?php

namespace Database\Seeders;

use App\Models\TradeClosingLink;
use Illuminate\Database\Seeder;

class TradeClosingLinkSeeder extends Seeder
{
    public function run(): void
    {
        $links = [
            10 => [
                'label' => [
                    'en' => 'Request trade access →',
                    'it' => 'Richiedi accesso trade →',
                    'ru' => 'Запросить trade access →',
                ],
                'url' => '/contact',
            ],
            20 => [
                'label' => [
                    'en' => 'Request samples →',
                    'it' => 'Richiedi campioni →',
                    'ru' => 'Запросить образцы →',
                ],
                'url' => '/request-samples',
            ],
        ];

        foreach ($links as $sortOrder => $link) {
            TradeClosingLink::query()->updateOrCreate(
                ['sort_order' => $sortOrder],
                [...$link, 'trade_closing_id' => 1, 'is_visible' => true],
            );
        }
    }
}
