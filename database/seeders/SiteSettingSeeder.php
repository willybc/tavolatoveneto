<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = SiteSetting::query()->firstOrCreate([], [
            'seo_title' => [
                'en' => 'Tavolato Veneto',
                'it' => 'Tavolato Veneto',
                'ru' => 'Tavolato Veneto',
            ],
            'seo_description' => [
                'en' => 'Italian wood surfaces for high-end interiors, crafted for designers, architects, builders, and long-term material performance.',
                'it' => 'Superfici italiane in legno per interni di alta gamma, realizzate per designer, architetti, costruttori e prestazioni materiche nel lungo periodo.',
                'ru' => 'Итальянские деревянные поверхности для премиальных интерьеров, созданные для дизайнеров, архитекторов, строителей и долгосрочной стабильности материала.',
            ],
            'contact_phone' => '+1 239-961-0985',
            'contact_email' => 'hello@tavolatoveneto.com',
            'inquiry_mail_enabled' => false,
            'inquiry_mail_to' => null,
            'copyright' => [
                'en' => '© 2026 Tavolato Veneto',
                'it' => '© 2026 Tavolato Veneto',
                'ru' => '© 2026 Tavolato Veneto',
            ],
            'og_image' => 'images/og/OA 1200x630_01.png',
            'logo_path' => 'images/logo.svg',
        ]);

        if (! $settings->copyright) {
            $settings->update([
                'copyright' => [
                    'en' => '© 2026 Tavolato Veneto',
                    'it' => '© 2026 Tavolato Veneto',
                    'ru' => '© 2026 Tavolato Veneto',
                ],
            ]);
        }

        if (! $settings->logo_path) {
            $settings->update(['logo_path' => 'images/logo.svg']);
        }
    }
}
