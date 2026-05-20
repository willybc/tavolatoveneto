<?php

namespace Database\Seeders;

use App\Models\CollectionPage;
use App\Models\CollectionPageFaqItem;
use Illuminate\Database\Seeder;

class CollectionPageFaqItemSeeder extends Seeder
{
    public function run(): void
    {
        $page = CollectionPage::query()->first();

        if (! $page) {
            return;
        }

        $page->update([
            'faq_heading' => [
                'en' => 'Questions About the Material',
                'it' => 'Domande sul materiale',
                'ru' => 'Вопросы о материале',
            ],
        ]);

        $items = [
            [
                'sort_order' => 10,
                'question' => ['en' => 'Why is producing each project from the same batch important?'],
                'answer' => ['en' => "Every Tavolato Veneto project is produced per order in Italy, allowing planks, stair treads, chevron, herringbone, and architectural components to be developed from the same production batch and finish cycle.\nThis creates greater continuity in tone, texture, and overall material character throughout the project — especially important in large residential interiors where different surfaces meet within the same visual environment."],
            ],
            [
                'sort_order' => 20,
                'question' => ['en' => 'Can different patterns and surfaces be matched within the same project?'],
                'answer' => ['en' => "Yes. Wide planks, chevron, herringbone, stair treads, wall applications, and custom architectural elements can all be produced in coordinated finishes and tonal directions.\nBecause production is handled together per project, the material language remains visually cohesive across multiple applications."],
            ],
            [
                'sort_order' => 30,
                'question' => ['en' => 'Are custom formats and dimensions available?'],
                'answer' => ['en' => "Yes. In addition to standard formats, Tavolato Veneto produces custom widths, lengths, pattern scales, stair components, and architectural elements depending on project requirements.\nThis flexibility allows the flooring system to integrate more naturally with the scale and proportions of each interior."],
            ],
            [
                'sort_order' => 40,
                'question' => ['en' => 'Why do tonal variations often appear stronger between different wood batches?'],
                'answer' => ['en' => "Wood is a natural material, and even within the same species, tonal variation can occur between separate production periods or raw material selections.\nProducing a project simultaneously helps maintain greater visual consistency across all surfaces installed within the space."],
            ],
            [
                'sort_order' => 50,
                'question' => ['en' => 'Are Tavolato Veneto surfaces suitable for large-scale residential projects?'],
                'answer' => ['en' => "Yes. The collections are designed to support cohesive architectural applications across flooring, stairs, wall elements, and custom detailing.\nThe combination of custom production, naturally dried finishes, and precision milling makes the material particularly suited for refined residential interiors where continuity and long-term performance matter."],
            ],
            [
                'sort_order' => 60,
                'question' => ['en' => 'What types of wood species are available?'],
                'answer' => ['en' => "European oak is the primary species within the collection, selected for tonal depth, stability, and architectural versatility.\nAdditional wood species and custom developments may also be available upon request depending on the scope of the project."],
            ],
            [
                'sort_order' => 70,
                'question' => ['en' => 'Why does Tavolato Veneto emphasize continuity across surfaces?'],
                'answer' => ['en' => 'A cohesive material palette creates calmer and more refined interiors. When floors, stairs, and architectural surfaces share the same tonal direction and finish character, the overall environment feels more intentional and visually balanced over time.'],
            ],
        ];

        foreach ($items as $item) {
            CollectionPageFaqItem::query()->updateOrCreate(
                [
                    'collection_page_id' => $page->id,
                    'sort_order' => $item['sort_order'],
                ],
                [...$item, 'is_visible' => true],
            );
        }
    }
}
