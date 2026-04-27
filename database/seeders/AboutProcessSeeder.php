<?php

namespace Database\Seeders;

use App\Models\AboutProcess;
use Illuminate\Database\Seeder;

class AboutProcessSeeder extends Seeder
{
    public function run(): void
    {
        AboutProcess::query()->firstOrCreate(
            ['id' => 1],
            [
                'eyebrow' => ['en' => 'Our process', 'it' => 'Il nostro processo', 'ru' => 'Наш процесс'],
                'is_visible' => true,
            ],
        );
    }
}
