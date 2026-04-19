<?php

namespace Database\Seeders;

use App\Models\HeaderLink;
use Illuminate\Database\Seeder;

class HeaderLinkSeeder extends Seeder
{
    public function run(): void
    {
        $links = [
            [
                'position' => 'left',
                'label' => [
                    'en' => 'Collections',
                    'it' => 'Collezioni',
                    'ru' => 'Коллекции',
                ],
                'url' => '#collections',
                'sort_order' => 10,
            ],
            [
                'position' => 'left',
                'label' => [
                    'en' => 'Applications',
                    'it' => 'Applicazioni',
                    'ru' => 'Применения',
                ],
                'url' => '#applications',
                'sort_order' => 20,
            ],
            [
                'position' => 'right',
                'label' => [
                    'en' => 'Trade',
                    'it' => 'Trade',
                    'ru' => 'Trade',
                ],
                'url' => '#trade',
                'sort_order' => 10,
            ],
            [
                'position' => 'right',
                'label' => [
                    'en' => 'Contact',
                    'it' => 'Contatto',
                    'ru' => 'Контакты',
                ],
                'url' => '#contact',
                'sort_order' => 20,
            ],
        ];

        foreach ($links as $link) {
            HeaderLink::query()->firstOrCreate(
                ['position' => $link['position'], 'sort_order' => $link['sort_order']],
                [...$link, 'is_visible' => true],
            );
        }
    }
}
