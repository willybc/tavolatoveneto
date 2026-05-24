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
                'image_path' => 'images/collections/wide-planks/1280x1000_card_feature_wideplanks_wide-plank-european-oak-flooring-florida.webp',
                'hero_image_path' => 'images/collections/wide-planks/1920x1200_collection_wideplanks_wide-plank-european-oak-flooring.webp',
                'mobile_hero_image_path' => 'images/collections/wide-planks/1200x1600_collection_wideplanks_wide-plank-european-oak-flooring.webp',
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
                'detail_cta_url' => '/request-samples',
                'finishes_headline' => ['en' => 'Curated finishes', 'it' => 'Finiture selezionate', 'ru' => 'Отобранные покрытия'],
                'finishes_body' => [
                    'en' => 'Five finishes shown. Full collection available. Each produced through the same naturally dried process — never UV-cured.',
                    'it' => 'Cinque finiture mostrate. Collezione completa disponibile. Ognuna prodotta con lo stesso processo di essiccazione naturale — mai UV-curata.',
                    'ru' => 'Показано пять покрытий. Полная коллекция доступна. Каждое произведено методом естественной сушки — без UV-отверждения.',
                ],
                'quote_image_path' => 'images/collections/wide-planks/1200x400_collection_wideplanks_wide-plank-european-oak-flooring.webp',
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
                'title' => ['en' => 'Parquet & Patterns', 'it' => 'Parquet e motivi', 'ru' => 'Паркет и узоры'],
                'description' => ['en' => 'Precision-laid compositions with exact alignment in tone and proportion', 'it' => 'Composizioni posate con precisione e allineamento esatto di tono e proporzione', 'ru' => 'Точные композиции с выверенным совпадением тona и пропорций'],
                'image_path' => 'images/collections/900x900_card_feature_parquet_italian-parquet-flooring.webp',
                'hero_image_path' => 'images/collections/parquet-patterns/1920x1200_collection_parquet_chevron-and-herringbone-wood-flooring.webp',
                'mobile_hero_image_path' => 'images/collections/parquet-patterns/1200x1600_collection_parquet_chevron-and-herringbone-wood-flooring.webp',
                'layout_variant' => 'standard',
                'detail_eyebrow' => ['en' => '02 — Parquet & Patterns', 'it' => '02 — Parquet e motivi', 'ru' => '02 — Паркет и узоры'],
                'detail_headline' => [
                    'en' => "The same Oak.\nDifferent\n<span class=\"font-semibold italic text-accent-deep\">compositions.</span>",
                    'it' => "La stessa quercia.\nDiverse\n<span class=\"font-semibold italic text-accent-deep\">composizioni.</span>",
                    'ru' => "Тот же дуб.\nРазные\n<span class=\"font-semibold italic text-accent-deep\">композиции.</span>",
                ],
                'detail_body' => [
                    'en' => "Chevron, herringbone, and custom geometries — all produced from the same batch as the wide planks.\n\nNo separate production. No variation in tone. One continuous material system.\n\nEach piece is precision-cut for exact alignment in scale, proportion, and finish.",
                    'it' => "Chevron, a spina di pesce e geometrie personalizzate — tutti prodotti dallo stesso lotto dei listoni larghi.\n\nNessuna produzione separata. Nessuna variazione di tono. Un sistema materiale continuo.\n\nOgni pezzo è tagliato con precisione per un perfetto allineamento di scala, proporzione e finitura.",
                    'ru' => "Шеврон, елочка и индивидуальные геометрии — все из той же партии, что и широкие доски.\n\nНикакого отдельного производства. Никакой вариации тона. Единая непрерывная система материала.\n\nКаждый элемент вырезан с точностью для идеального совпадения масштаба, пропорции и покрытия.",
                ],
                'detail_cta_label' => ['en' => 'Request samples', 'it' => 'Richiedi campioni', 'ru' => 'Запросить образцы'],
                'detail_cta_url' => '/request-samples',
                'finishes_headline' => ['en' => 'Pattern options', 'it' => 'Opzioni di motivo', 'ru' => 'Варианты узора'],
                'finishes_body' => [
                    'en' => 'All three patterns are available in the same finish and batch as your wide planks — no separate order required.',
                    'it' => 'Tutti e tre i motivi sono disponibili nella stessa finitura e lotto dei listoni larghi — nessun ordine separato richiesto.',
                    'ru' => 'Все три узора доступны в той же отделке и партии, что и широкие доски — никакого отдельного заказа.',
                ],
            ],
            30 => [
                'slug' => 'wall-panels',
                'title' => ['en' => 'Wall Panels', 'it' => 'Pannelli parete', 'ru' => 'Стеновые панели'],
                'card_title' => ['en' => 'Wood Wall Texture', 'it' => 'Texture legno parete', 'ru' => 'Деревянная текстура стен'],
                'description' => ['en' => 'Vertical surface applications', 'it' => 'Applicazioni per superfici verticali', 'ru' => 'Применение на вертикальных поверхностях'],
                'image_path' => 'images/collections/900x900_card_feature_wallpanel_european-oak-wall-paneling.webp',
                'hero_image_path' => 'images/collections/wall-panels/1920x1200_collection_wallpanel_architectural-wood-wall-panels.webp',
                'mobile_hero_image_path' => 'images/collections/wall-panels/1200x1600_collection_wallpanel_architectural-wood-wall-panels.webp',
                'layout_variant' => 'standard',
                'detail_eyebrow' => ['en' => '03 — Wall Panels', 'it' => '03 — Pannelli parete', 'ru' => '03 — Стеновые панели'],
                'detail_headline' => [
                    'en' => "Extending\nthe material\n<span class=\"font-semibold italic text-accent-soft\">vertically.</span>",
                    'it' => "Estendere\nil materiale\n<span class=\"font-semibold italic text-accent-soft\">verticalmente.</span>",
                    'ru' => "Расширяя\nматериал\n<span class=\"font-semibold italic text-accent-soft\">вертикально.</span>",
                ],
                'detail_body' => [
                    'en' => "Wall panels are not a separate product — they are a continuation of the same material.\n\nProduced as part of a continuous material system as the floor for complete continuity in tone, grain, and finish.",
                    'it' => "I pannelli parete non sono un prodotto separato — sono una continuazione dello stesso materiale.\n\nProdotti come parte di un sistema materiale continuo insieme al pavimento per una completa continuità di tono, venatura e finitura.",
                    'ru' => "Стеновые панели — это не отдельный продукт, они являются продолжением того же материала.\n\nПроизводятся как часть непрерывной системы материалов вместе с полом для полной непрерывности тона, текстуры и покрытия.",
                ],
                'detail_cta_label' => ['en' => 'Request samples', 'it' => 'Richiedi campioni', 'ru' => 'Запросить образцы'],
                'detail_cta_url' => '/request-samples',
                'quote_image_path' => 'images/collections/wall-panels/1200x400_collection_wallpanel_wood-wall-panels-naples.webp',
                'quote_text' => [
                    'en' => '"The same grain and finish rising from the floor to the wall — uninterrupted."',
                    'it' => '"La stessa venatura e finitura che sale dal pavimento alla parete — senza interruzioni."',
                    'ru' => '"Та же текстура и покрытие, поднимающиеся от пола к стене — без перерыва."',
                ],
                'quote_context' => [
                    'en' => 'Vertical integration · Single production run',
                    'it' => 'Integrazione verticale · Unica produzione',
                    'ru' => 'Вертикальная интеграция · Единый производственный цикл',
                ],
                'quote_details' => [
                    'en' => "Wall Panels + Wide Planks\nSame batch · Coordinated with flooring collections",
                    'it' => "Pannelli parete + Listoni larghi\nStesso lotto · Coordinato con le collezioni pavimento",
                    'ru' => "Стеновые панели + Широкие доски\nТа же партия · В координации с коллекциями полов",
                ],
            ],
            40 => [
                'slug' => 'stairs-treads',
                'title' => ['en' => 'Stairs & Treads', 'it' => 'Scale e gradini', 'ru' => 'Лестницы и ступени'],
                'description' => ['en' => 'Integrated material solutions across every plane', 'it' => 'Soluzioni materiche integrate su ogni piano', 'ru' => 'Интегрированные материальные решения для каждой плоскости'],
                'image_path' => 'images/collections/900x900_card_feature_stairs_continuous-wood-stairs-and-flooring.webp',
                'hero_image_path' => 'images/collections/stairs-treads/1920x1200_collection_stairs_modern-wood-stair-treads.webp',
                'mobile_hero_image_path' => 'images/collections/stairs-treads/1200x1600_collection_stairs_modern-wood-stair-treads.webp',
                'layout_variant' => 'standard',
                'detail_eyebrow' => ['en' => '04 — Stairs & Treads', 'it' => '04 — Scale e Gradini', 'ru' => '04 — Лестницы и ступени'],
                'detail_headline' => [
                    'en' => "Every transition.<br>\n<span class=\"font-semibold italic text-accent-deep\">Same material.</span>",
                    'it' => "Ogni transizione.<br>\n<span class=\"font-semibold italic text-accent-deep\">Stesso materiale.</span>",
                    'ru' => "Каждый переход.<br>\n<span class=\"font-semibold italic text-accent-deep\">Тот же материал.</span>",
                ],
                'detail_body' => [
                    'en' => "Treads, risers, and transition profiles produced from the same batch as the floor.\n\nContinuity carried through every transition — with precision-milled components for exact fit and structural stability.",
                    'it' => "Gradini, alzate e profili di transizione prodotti dallo stesso lotto del pavimento.\n\nContinuità portata attraverso ogni transizione — con componenti fresati con precisione per un adattamento esatto e stabilità strutturale.",
                    'ru' => "Ступени, подступенки и переходные профили из той же партии, что и пол.\n\nНепрерывность через каждый переход — с компонентами, фрезерованными с точностью для точной подгонки и структурной стабильности.",
                ],
                'detail_cta_label' => ['en' => 'Request samples', 'it' => 'Richiedi campioni', 'ru' => 'Запросить образцы'],
                'detail_cta_url' => '/request-samples',
                'detail_inverted' => true,
            ],
            50 => [
                'slug' => 'white-oak-series',
                'title' => ['en' => 'White Oak Series', 'it' => 'Serie rovere bianco', 'ru' => 'Серия белого дуба'],
                'description' => ['en' => 'Color collections', 'it' => 'Collezioni colore', 'ru' => 'Цветовые коллекции'],
                'image_path' => 'images/collections/900x900_card_feature_whiteoakseries_luxury-white-oak-flooring.webp',
                'hero_image_path' => 'images/collections/white-oak-series/1920x1200_collection_whiteoakseries_sapwood-free-european-oak.webp',
                'mobile_hero_image_path' => 'images/collections/white-oak-series/1200x1600_collection_whiteoakseries_sapwood-free-european-oak.webp',
                'layout_variant' => 'standard',
                'detail_eyebrow' => ['en' => '05 — White Oak Series', 'it' => '05 — Serie Rovere Bianco', 'ru' => '05 — Серия Белого Дуба'],
                'detail_headline' => [
                    'en' => "Different tones.<br>\n<span class=\"font-semibold italic text-accent-deep\">One process.</span>",
                    'it' => "Toni diversi.<br>\n<span class=\"font-semibold italic text-accent-deep\">Un processo.</span>",
                    'ru' => "Разные тона.<br>\n<span class=\"font-semibold italic text-accent-deep\">Один процесс.</span>",
                ],
                'detail_body' => [
                    'en' => "A curated palette of finishes — from the most natural expression to deeper architectural tones.\n\nEach finish is produced through the same naturally dried process and available across all surface types.",
                    'it' => "Una palette curata di finiture — dall'espressione più naturale ai toni architettonici più profondi.\n\nOgni finitura è prodotta attraverso lo stesso processo di essiccazione naturale e disponibile su tutti i tipi di superficie.",
                    'ru' => "Кураторская палитра покрытий — от наиболее естественного выражения до более глубоких архитектурных тонов.\n\nКаждое покрытие производится по одному и тому же процессу естественной сушки и доступно для всех типов поверхностей.",
                ],
                'detail_cta_label' => ['en' => 'Request samples', 'it' => 'Richiedi campioni', 'ru' => 'Запросить образцы'],
                'detail_cta_url' => '/request-samples',
                'detail_inverted' => true,
                'finishes_headline' => ['en' => 'Curated finishes', 'it' => 'Finiture selezionate', 'ru' => 'Отобранные покрытия'],
                'finishes_body' => [
                    'en' => 'Five finishes shown. Full collection available. Each produced through the same naturally dried process — never UV-cured.',
                    'it' => 'Cinque finiture mostrate. Collezione completa disponibile. Ognuna prodotta con lo stesso processo di essiccazione naturale — mai UV-curata.',
                    'ru' => 'Показано пять покрытий. Полная коллекция доступна. Каждое произведено методом естественной сушки — без UV-отверждения.',
                ],
            ],
            60 => [
                'slug' => 'geometric-inlays',
                'title' => ['en' => 'Geometric Inlays', 'it' => 'Intarsi geometrici', 'ru' => 'Геометрические инкрустации'],
                'description' => ['en' => 'Metal · Glass · Stone', 'it' => 'Metallo · Vetro · Pietra', 'ru' => 'Металл · Стекло · Камень'],
                'image_path' => 'images/collections/900x900_card_feature_geometric_custom-architectural-wood-surfaces.webp',
                'hero_image_path' => 'images/collections/geometric-inlays/1920x1200_collection_geometric_custom-wood-inlays.webp',
                'mobile_hero_image_path' => 'images/collections/geometric-inlays/1200x1600_collection_geometric_custom-wood-inlays.webp',
                'layout_variant' => 'standard',
                'detail_eyebrow' => ['en' => '06 — Geometric Inlays', 'it' => '06 — Intarsi geometrici', 'ru' => '06 — Геометрические инкрустации'],
                'detail_headline' => [
                    'en' => "Metal. Glass.\nStone. <span class=\"font-semibold italic text-accent-deep\">Inlays.</span>",
                    'it' => "Metallo. Vetro.\nPietra. <span class=\"font-semibold italic text-accent-deep\">Intarsi.</span>",
                    'ru' => "Металл. Стекло.\nКамень. <span class=\"font-semibold italic text-accent-deep\">Инкрустации.</span>",
                ],
                'detail_body' => [
                    'en' => "Precision-integrated inlays set within European Oak surfaces.\n\nEach composition is designed and produced per project — with exact control of alignment and material integration.",
                    'it' => "Intarsi integrati con precisione nelle superfici in rovere europeo.\n\nOgni composizione è progettata e prodotta per progetto — con controllo esatto dell'allineamento e dell'integrazione del materiale.",
                    'ru' => "Инкрустации, точно интегрированные в поверхности из европейского дуба.\n\nКаждая композиция проектируется и производится под конкретный проект — с точным контролем выравнивания и интеграции материала.",
                ],
                'detail_cta_label' => ['en' => 'Request samples', 'it' => 'Richiedi campioni', 'ru' => 'Запросить образцы'],
                'detail_cta_url' => '/request-samples',
                'detail_inverted' => true,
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
