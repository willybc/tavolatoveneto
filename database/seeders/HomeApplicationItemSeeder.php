<?php

namespace Database\Seeders;

use App\Models\HomeApplicationItem;
use Illuminate\Database\Seeder;

class HomeApplicationItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'eyebrow' => [
                    'en' => 'Geometric Expression',
                    'it' => 'Espressione geometrica',
                    'ru' => 'Геометрическая выразительность',
                ],
                'title' => [
                    'en' => "Parquet\nPatterns",
                    'it' => "Motivi\nparquet",
                    'ru' => "Паркетные\nузоры",
                ],
                'body' => [
                    'en' => "Precision in every composition.\nChevron, herringbone, and custom geometries crafted to align perfectly in tone, scale, and proportion.",
                    'it' => "Precisione in ogni composizione.\nChevron, spina di pesce e geometrie personalizzate realizzate per allinearsi perfettamente in tono, scala e proporzione.",
                    'ru' => "Точность в каждой композиции.\nШеврон, елочка и индивидуальные геометрии, созданные для идеального совпадения тона, масштаба и пропорций.",
                ],
                'image_path' => 'images/applications/1280x600_home_application_parquet_patterns_wood-flooring.webp',
                'alignment' => 'left',
                'content_offset' => 'lg:ml-16',
                'image_position' => 'object-[50%_54%]',
                'overlay_variant' => 'soft',
                'sort_order' => 10,
            ],
            [
                'eyebrow' => [
                    'en' => 'Vertical Integration',
                    'it' => 'Integrazione verticale',
                    'ru' => 'Вертикальная интеграция',
                ],
                'title' => [
                    'en' => "Wall\nPanels",
                    'it' => "Pannelli\nparete",
                    'ru' => "Стеновые\nпанели",
                ],
                'body' => [
                    'en' => "Continuity beyond the floor.\nWall applications produced using the same material system - maintaining alignment in tone, texture, and performance.",
                    'it' => "Continuita oltre il pavimento.\nApplicazioni a parete prodotte con lo stesso sistema materico, mantenendo allineamento in tono, texture e prestazioni.",
                    'ru' => "Непрерывность за пределами пола.\nСтеновые решения производятся в той же материальной системе, сохраняя единство тона, текстуры и эксплуатационных свойств.",
                ],
                'image_path' => 'images/applications/1280x600_home_application_wallpanel_wood-flooring.webp',
                'alignment' => 'right',
                'content_offset' => 'lg:mr-[260px]',
                'image_position' => 'object-[50%_55%]',
                'overlay_variant' => 'warm',
                'sort_order' => 20,
            ],
        ];

        foreach ($items as $item) {
            HomeApplicationItem::query()->firstOrCreate(
                ['sort_order' => $item['sort_order']],
                [...$item, 'is_visible' => true],
            );
        }
    }
}
