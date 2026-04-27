<?php

namespace Database\Seeders;

use App\Models\TradeSystem;
use Illuminate\Database\Seeder;

class TradeSystemSeeder extends Seeder
{
    public function run(): void
    {
        TradeSystem::query()->firstOrCreate(
            ['id' => 1],
            [
                'eyebrow' => [
                    'en' => 'A Fully Integrated System',
                    'it' => 'Un sistema completamente integrato',
                    'ru' => 'Полностью интегрированная система',
                ],
                'is_visible' => true,
            ],
        );
    }
}
