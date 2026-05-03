<?php

namespace Database\Seeders;

use App\Models\CollectionPage;
use Illuminate\Database\Seeder;

class CollectionPageSeeder extends Seeder
{
    public function run(): void
    {
        CollectionPage::query()->firstOrCreate(
            ['id' => 1],
            [
                'meta_title' => [
                    'en' => 'Collections | Tavolato Veneto',
                    'it' => 'Collezioni | Tavolato Veneto',
                    'ru' => 'Коллекции | Tavolato Veneto',
                ],
                'meta_description' => [
                    'en' => 'Precision-milled wood collections from Veneto for planks, parquet, stairs, wall textures, and custom formats.',
                    'it' => 'Collezioni in legno fresate con precisione in Veneto per listoni, parquet, scale, texture a parete e formati personalizzati.',
                    'ru' => 'Коллекции деревянных поверхностей точной обработки из Венето для досок, паркета, лестниц, стеновых текстур и индивидуальных форматов.',
                ],
                'image_alt' => [
                    'en' => 'Dining interior with Tavolato Veneto wood flooring and furniture',
                    'it' => 'Interno dining con pavimento e arredi in legno Tavolato Veneto',
                    'ru' => 'Обеденный интерьер с деревянным полом и мебелью Tavolato Veneto',
                ],
                'hero_image_path' => 'images/collections/hero.png',
                'hero_title' => [
                    'en' => 'Collections',
                    'it' => 'Collezioni',
                    'ru' => 'Коллекции',
                ],
                'hero_body' => [
                    'en' => 'Precision-milled in Veneto — each collection available in custom formats, dimensions, and sapwood-free selection',
                    'it' => 'Fresate con precisione in Veneto: ogni collezione e disponibile in formati, dimensioni e selezione senza alburno personalizzati',
                    'ru' => 'Точная обработка в Венето — каждая коллекция доступна в индивидуальных форматах, размерах и отборе без заболони',
                ],
                'story_headline' => [
                    'en' => "One material\nsystem.\nEvery surface.",
                    'it' => "Un sistema\nmaterico.\nOgni superficie.",
                    'ru' => "Одна система\nматериала.\nЛюбая поверхность.",
                ],
                'story_paragraph_one' => [
                    'en' => 'Every collection is produced from the same batch and finish, ensuring complete chromatic continuity across planks, patterns, stairs, and wall panels.',
                    'it' => 'Ogni collezione e prodotta dallo stesso lotto e con la stessa finitura, assicurando completa continuita cromatica tra listoni, motivi, scale e pannelli parete.',
                    'ru' => 'Каждая коллекция производится из одной партии и с одним покрытием, обеспечивая полную хроматическую непрерывность между досками, узорами, лестницами и стеновыми панелями.',
                ],
                'story_paragraph_two' => [
                    'en' => 'This is what makes Tavolato Veneto a material system — not a product catalogue.',
                    'it' => 'Questo rende Tavolato Veneto un sistema materico, non un catalogo prodotti.',
                    'ru' => 'Именно это делает Tavolato Veneto системой материала, а не каталогом продуктов.',
                ],
                'collections_eyebrow' => [
                    'en' => 'Collections',
                    'it' => 'Collezioni',
                    'ru' => 'Коллекции',
                ],
                'collections_cta_label' => [
                    'en' => 'Explore the design catalog',
                    'it' => 'Esplora il catalogo design',
                    'ru' => 'Открыть дизайн-каталог',
                ],
                'collections_cta_url' => '#contact',
                'finish_eyebrow' => [
                    'en' => 'The finish',
                    'it' => 'La finitura',
                    'ru' => 'Покрытие',
                ],
                'finish_headline_first' => [
                    'en' => 'Naturally',
                    'it' => 'Naturalmente',
                    'ru' => 'Естественно',
                ],
                'finish_headline_emphasis' => [
                    'en' => 'dried.',
                    'it' => 'essiccata.',
                    'ru' => 'высушено.',
                ],
                'finish_headline_rest' => [
                    'en' => "Integrated,\nnot coated.",
                    'it' => "Integrata,\nnon rivestita.",
                    'ru' => "Интегрировано,\nне нанесено.",
                ],
                'finish_body' => [
                    'en' => "A slow-curing process that allows the finish to penetrate the wood fiber — becoming part of the material rather than sitting on the surface.\nNo artificial surface film. Greater resistance to stains and everyday wear.",
                    'it' => "Un processo di lenta maturazione che consente alla finitura di penetrare nella fibra del legno, diventando parte del materiale invece di restare in superficie.\nNessun film superficiale artificiale. Maggiore resistenza alle macchie e all’usura quotidiana.",
                    'ru' => "Медленный процесс отверждения позволяет покрытию проникать в волокна древесины и становиться частью материала, а не оставаться на поверхности.\nБез искусственной поверхностной пленки. Более высокая стойкость к пятнам и ежедневному износу.",
                ],
                'finish_cta_label' => [
                    'en' => 'Request samples',
                    'it' => 'Richiedi campioni',
                    'ru' => 'Запросить образцы',
                ],
                'finish_cta_url' => '#contact',
                'specifications_eyebrow' => [
                    'en' => 'Specification data',
                    'it' => 'Dati di specifica',
                    'ru' => 'Данные спецификации',
                ],
                'specifications' => [
                    ['label' => ['en' => 'Drying process', 'it' => 'Processo di essiccazione', 'ru' => 'Процесс сушки'], 'value' => ['en' => 'Natural dry — 36 hours', 'it' => 'Essiccazione naturale — 36 ore', 'ru' => 'Естественная сушка — 36 часов']],
                    ['label' => ['en' => 'Surface treatment', 'it' => 'Trattamento superficie', 'ru' => 'Обработка поверхности'], 'value' => ['en' => 'Integrated, not surface-applied', 'it' => 'Integrato, non applicato in superficie', 'ru' => 'Интегрированная, не поверхностная']],
                    ['label' => ['en' => 'Origin', 'it' => 'Origine', 'ru' => 'Происхождение'], 'value' => ['en' => '100% crafted in Veneto, Italy', 'it' => '100% realizzato in Veneto, Italia', 'ru' => '100% изготовлено в Венето, Италия']],
                    ['label' => ['en' => 'Grading', 'it' => 'Selezione', 'ru' => 'Сортировка'], 'value' => ['en' => 'Sapwood-free European oak selection', 'it' => 'Rovere europeo senza alburno', 'ru' => 'Европейский дуб без заболони']],
                    ['label' => ['en' => 'Production', 'it' => 'Produzione', 'ru' => 'Производство'], 'value' => ['en' => 'Per project · 10-12 week timeline', 'it' => 'Per progetto · tempistiche 10-12 settimane', 'ru' => 'Под проект · срок 10-12 недель']],
                    ['label' => ['en' => 'Certification', 'it' => 'Certificazione', 'ru' => 'Сертификация'], 'value' => ['en' => 'CARB Phase 2 Certified', 'it' => 'CARB Phase 2 Certified', 'ru' => 'CARB Phase 2 Certified']],
                    ['label' => ['en' => 'Custom formats', 'it' => 'Formati personalizzati', 'ru' => 'Индивидуальные форматы'], 'value' => ['en' => 'Available on request', 'it' => 'Disponibili su richiesta', 'ru' => 'Доступны по запросу']],
                ],
                'is_visible' => true,
            ],
        );
    }
}
