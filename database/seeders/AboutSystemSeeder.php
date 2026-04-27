<?php

namespace Database\Seeders;

use App\Models\AboutSystem;
use Illuminate\Database\Seeder;

class AboutSystemSeeder extends Seeder
{
    public function run(): void
    {
        AboutSystem::query()->firstOrCreate(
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
