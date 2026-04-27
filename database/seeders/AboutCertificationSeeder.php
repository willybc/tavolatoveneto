<?php

namespace Database\Seeders;

use App\Models\AboutCertification;
use Illuminate\Database\Seeder;

class AboutCertificationSeeder extends Seeder
{
    public function run(): void
    {
        AboutCertification::query()->firstOrCreate(
            ['id' => 1],
            [
                'eyebrow' => [
                    'en' => 'Certifications & standards',
                    'it' => 'Certificazioni e standard',
                    'ru' => 'Сертификации и стандарты',
                ],
                'is_visible' => true,
            ],
        );
    }
}
