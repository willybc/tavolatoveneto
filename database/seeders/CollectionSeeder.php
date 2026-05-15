<?php

namespace Database\Seeders;

use App\Models\Collection;
use Illuminate\Database\Seeder;

class CollectionSeeder extends Seeder
{
    public function run(): void
    {
        $footerSortOrders = [
            'wide-planks' => 10,
            'parquet-patterns' => 20,
            'wall-panels' => 30,
            'stairs-treads' => 40,
            'white-oak-series' => 50,
            'geometric-inlays' => 60,
        ];
        $homeSortOrders = [
            'wide-planks' => 10,
            'parquet-patterns' => 20,
            'stairs-treads' => 30,
        ];

        $collections = [
            10 => [
                'slug' => 'wide-planks',
                'title' => ['en' => 'Wide Planks', 'it' => 'Listoni larghi', 'ru' => 'Широкие доски'],
                'description' => [
                    'en' => 'Extended formats for continuous, uninterrupted surfaces',
                    'it' => 'Formati estesi per superfici continue e ininterrotte',
                    'ru' => 'Удлиненные форматы для непрерывных поверхностей',
                ],
                'image_path' => 'images/collections/wide-planks/gallery-featured.png',
                'hero_image_path' => 'images/collections/wide-planks/hero.png',
                'hero_image_alt' => ['en' => 'Wide Planks interior with continuous oak flooring', 'it' => 'Interno Wide Planks con pavimento continuo in rovere', 'ru' => 'Интерьер Wide Planks с непрерывным дубовым полом'],
                'layout_variant' => 'featured',
                'detail_eyebrow' => ['en' => '01 — Wide Planks', 'it' => '01 — Listoni larghi', 'ru' => '01 — Широкие доски'],
                'detail_headline' => [
                    'en' => "Extended format.\nUninterrupted\nsurfaces.",
                    'it' => "Formato esteso.\nSuperfici\ncontinue.",
                    'ru' => "Расширенный формат.\nНепрерывные\nповерхности.",
                ],
                'detail_body' => [
                    'en' => "Engineered and solid wide planks in European White Oak — with other species available upon request.\n\nSelect · Balanced · Character — curated for tonal continuity.\n\nAvailable in standard and custom dimensions — from residential formats to oversized architectural scales.",
                    'it' => "Listoni larghi ingegnerizzati e masselli in rovere europeo, con altre essenze disponibili su richiesta.\n\nSelect · Balanced · Character — selezionati per continuita tonale.\n\nDisponibili in dimensioni standard e personalizzate, dai formati residenziali alle scale architettoniche oversize.",
                    'ru' => "Инженерные и массивные широкие доски из европейского белого дуба, другие породы доступны по запросу.\n\nSelect · Balanced · Character — подобраны для тональной непрерывности.\n\nДоступны стандартные и индивидуальные размеры — от жилых форматов до крупных архитектурных масштабов.",
                ],
                'detail_cta_label' => ['en' => 'Request samples', 'it' => 'Richiedi campioni', 'ru' => 'Запросить образцы'],
                'detail_cta_url' => '/contact',
                'finishes_headline' => ['en' => 'Available finishes', 'it' => 'Finiture disponibili', 'ru' => 'Доступные покрытия'],
                'finishes_body' => [
                    'en' => 'All finishes are naturally dried through a 36-hour process — no UV-cured coatings.',
                    'it' => 'Tutte le finiture sono essiccate naturalmente con un processo di 36 ore, senza rivestimenti UV.',
                    'ru' => 'Все покрытия сушатся естественным способом в течение 36 часов — без UV-отверждения.',
                ],
                'quote_image_path' => 'images/collections/wide-planks/quote.png',
                'quote_text' => [
                    'en' => '"Wide Plank Naturale — the grain reads uninterrupted across the entire surface."',
                    'it' => '"Wide Plank Naturale — la venatura scorre continua su tutta la superficie."',
                    'ru' => '"Wide Plank Naturale — рисунок древесины читается непрерывно по всей поверхности."',
                ],
                'quote_context' => ['en' => 'Residential interior · Naples, FL', 'it' => 'Interno residenziale · Naples, FL', 'ru' => 'Жилой интерьер · Naples, FL'],
                'quote_details' => [
                    'en' => "Wide Planks · Naturally dried finish\nEngineered European Oak",
                    'it' => "Listoni larghi · Finitura essiccata naturalmente\nRovere europeo ingegnerizzato",
                    'ru' => "Широкие доски · Покрытие естественной сушки\nИнженерный европейский дуб",
                ],
            ],
            20 => [
                'slug' => 'parquet-patterns',
                'title' => ['en' => "Parquet &\nGeometric Patterns", 'it' => "Parquet e\nmotivi geometrici", 'ru' => "Паркет и\nгеометрические узоры"],
                'description' => ['en' => 'Precision-laid compositions with exact alignment in tone and proportion', 'it' => 'Composizioni posate con precisione e allineamento esatto di tono e proporzione', 'ru' => 'Точные композиции с выверенным совпадением тона и пропорций'],
                'image_path' => 'images/collections/parquet-patterns.png',
                'hero_image_path' => 'images/collections/parquet-patterns.png',
                'layout_variant' => 'standard',
            ],
            30 => [
                'slug' => 'wall-panels',
                'title' => ['en' => 'Wall Panels', 'it' => 'Pannelli parete', 'ru' => 'Стеновые панели'],
                'description' => ['en' => 'Vertical surface applications', 'it' => 'Applicazioni per superfici verticali', 'ru' => 'Применение на вертикальных поверхностях'],
                'image_path' => 'images/collections/stairs-surfaces.png',
                'hero_image_path' => 'images/collections/stairs-surfaces.png',
                'layout_variant' => 'standard',
            ],
            40 => [
                'slug' => 'stairs-treads',
                'title' => ['en' => "Stairs &\nVertical Surfaces", 'it' => "Scale e\nsuperfici verticali", 'ru' => "Лестницы и\nвертикальные поверхности"],
                'description' => ['en' => 'Integrated material solutions across every plane', 'it' => 'Soluzioni materiche integrate su ogni piano', 'ru' => 'Интегрированные материальные решения для каждой плоскости'],
                'image_path' => 'images/collections/stairs-surfaces.png',
                'hero_image_path' => 'images/collections/stairs-surfaces.png',
                'layout_variant' => 'standard',
            ],
            50 => [
                'slug' => 'white-oak-series',
                'title' => ['en' => 'White Oak Series', 'it' => 'Serie rovere bianco', 'ru' => 'Серия белого дуба'],
                'description' => ['en' => 'Color collections · 12 finishes', 'it' => 'Collezioni colore · 12 finiture', 'ru' => 'Цветовые коллекции · 12 покрытий'],
                'image_path' => 'images/collections/stairs-surfaces.png',
                'hero_image_path' => 'images/collections/stairs-surfaces.png',
                'layout_variant' => 'standard',
            ],
            60 => [
                'slug' => 'geometric-inlays',
                'title' => ['en' => 'Geometric Inlays', 'it' => 'Intarsi geometrici', 'ru' => 'Геометрические инкрустации'],
                'description' => ['en' => 'Metal · Glass · Stone', 'it' => 'Metallo · Vetro · Pietra', 'ru' => 'Металл · Стекло · Камень'],
                'image_path' => 'images/collections/stairs-surfaces.png',
                'hero_image_path' => 'images/collections/stairs-surfaces.png',
                'layout_variant' => 'standard',
            ],
        ];

        foreach ($collections as $sortOrder => $collection) {
            $footerSortOrder = $footerSortOrders[$collection['slug']] ?? null;
            $homeSortOrder = $homeSortOrders[$collection['slug']] ?? null;

            Collection::query()->updateOrCreate(
                ['slug' => $collection['slug']],
                [
                    ...$collection,
                    'sort_order' => $sortOrder,
                    'show_on_home' => $homeSortOrder !== null,
                    'home_sort_order' => $homeSortOrder,
                    'show_in_footer' => $footerSortOrder !== null,
                    'footer_sort_order' => $footerSortOrder,
                    'is_visible' => true,
                ],
            );
        }
    }
}
