<?php

namespace Database\Seeders;

use App\Models\HomeForWho;
use Illuminate\Database\Seeder;

class HomeForWhoSeeder extends Seeder
{
    public function run(): void
    {
        HomeForWho::query()->updateOrCreate(
            [],
            [
                'headline' => [
                    'en' => 'One system. Fully integrated.',
                    'it' => 'Un sistema. Completamente integrato.',
                    'ru' => 'Единая система. Полная интеграция.',
                ],
            ],
        );
    }
}
