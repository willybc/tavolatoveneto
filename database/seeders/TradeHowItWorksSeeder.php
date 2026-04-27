<?php

namespace Database\Seeders;

use App\Models\TradeHowItWorks;
use Illuminate\Database\Seeder;

class TradeHowItWorksSeeder extends Seeder
{
    public function run(): void
    {
        TradeHowItWorks::query()->firstOrCreate(
            ['id' => 1],
            [
                'eyebrow' => [
                    'en' => 'How it works',
                    'it' => 'Come funziona',
                    'ru' => 'Как это работает',
                ],
                'is_visible' => true,
            ],
        );
    }
}
