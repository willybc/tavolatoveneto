<?php

namespace Database\Seeders;

use App\Models\CollectionPage;
use Illuminate\Database\Seeder;

class CollectionPageSeeder extends Seeder
{
    public function run(): void
    {
        CollectionPage::query()->updateOrCreate(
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
                'hero_image_path' => 'images/collections/wide-planks/1920x1200_collection_luxury-wood-flooring-collections.webp',
                'mobile_hero_image_path' => 'images/collections/wide-planks/1200x1600_collection_luxury-wood-flooring-collections.webp',
                'hero_title' => [
                    'en' => "One material.\nEvery surface.",
                    'it' => "Un materiale.\nOgni superficie.",
                    'ru' => "Один материал.\nЛюбая поверхность.",
                ],
                'hero_body' => [
                    'en' => 'Precision-crafted in Veneto — produced from the same batch for complete material continuity.',
                    'it' => 'Realizzato con precisione in Veneto: prodotto dallo stesso lotto per una continuita materica completa.',
                    'ru' => 'Точное производство в Венето — из одной партии для полной непрерывности материала.',
                ],
                'story_headline' => [
                    'en' => "Six collections.\nOne material system.",
                    'it' => "Sei collezioni.\nUn sistema materico.",
                    'ru' => "Шесть коллекций.\nОдна система материала.",
                ],
                'story_paragraph_one' => [
                    'en' => "One material. One production run.\nContinuity across every surface.",
                    'it' => "Un materiale. Un unico lotto produttivo.\nContinuita su ogni superficie.",
                    'ru' => "Один материал. Один производственный цикл.\nНепрерывность на каждой поверхности.",
                ],
                'story_paragraph_two' => [
                    'en' => null,
                    'it' => null,
                    'ru' => null,
                ],
                'collections_eyebrow' => [
                    'en' => 'Collections',
                    'it' => 'Collezioni',
                    'ru' => 'Коллекции',
                ],
                'collections_cta_label' => [
                    'en' => 'Request trade access',
                    'it' => 'Richiedi accesso trade',
                    'ru' => 'Запросить trade access',
                ],
                'collections_cta_url' => '/trade',
                'finish_eyebrow' => [
                    'en' => '',
                    'it' => '',
                    'ru' => '',
                ],
                'finish_headline_first' => [
                    'en' => 'One batch.',
                    'it' => 'Un lotto.',
                    'ru' => 'Одна партия.',
                ],
                'finish_headline_emphasis' => [
                    'en' => 'Every surface.',
                    'it' => 'Ogni superficie.',
                    'ru' => 'Любая поверхность.',
                ],
                'finish_headline_rest' => [
                    'en' => null,
                    'it' => null,
                    'ru' => null,
                ],
                'finish_body' => [
                    'en' => 'All collections are produced from the same batch of European Oak for each project — ensuring complete consistency across floors, vertical surfaces, stairs, and patterns.',
                    'it' => 'Tutte le collezioni sono prodotte dallo stesso lotto di rovere europeo per ogni progetto, garantendo coerenza completa tra pavimenti, superfici verticali, scale e motivi.',
                    'ru' => 'Все коллекции производятся из одной партии европейского дуба для каждого проекта, обеспечивая полную согласованность полов, вертикальных поверхностей, лестниц и узоров.',
                ],
                'finish_cta_label' => [
                    'en' => '',
                    'it' => '',
                    'ru' => '',
                ],
                'finish_cta_url' => '/trade',
                'specifications_eyebrow' => [
                    'en' => 'Specification data',
                    'it' => 'Dati di specifica',
                    'ru' => 'Данные спецификации',
                ],
                'faq_heading' => [
                    'en' => 'Questions About the Material',
                    'it' => 'Domande sul materiale',
                    'ru' => 'Вопросы о материале',
                ],
                'is_visible' => true,
            ],
        );
    }
}
