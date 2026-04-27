<?php

namespace Database\Seeders;

use App\Models\TradeClosing;
use Illuminate\Database\Seeder;

class TradeClosingSeeder extends Seeder
{
    public function run(): void
    {
        TradeClosing::query()->firstOrCreate(
            ['id' => 1],
            [
                'eyebrow' => [
                    'en' => 'Tavolato Veneto',
                    'it' => 'Tavolato Veneto',
                    'ru' => 'Tavolato Veneto',
                ],
                'headline_line_one' => [
                    'en' => 'A wood floor',
                    'it' => 'Un pavimento in legno',
                    'ru' => 'Деревянный пол,',
                ],
                'headline_line_two' => [
                    'en' => 'that protects',
                    'it' => 'che protegge',
                    'ru' => 'который защищает',
                ],
                'headline_prefix' => [
                    'en' => 'your ',
                    'it' => 'la tua ',
                    'ru' => 'вашу ',
                ],
                'headline_emphasis' => [
                    'en' => 'reputation',
                    'it' => 'reputazione',
                    'ru' => 'репутацию',
                ],
                'is_visible' => true,
            ],
        );
    }
}
