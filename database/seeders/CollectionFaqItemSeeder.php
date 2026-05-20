<?php

namespace Database\Seeders;

use App\Models\Collection;
use App\Models\CollectionFaqItem;
use Illuminate\Database\Seeder;

class CollectionFaqItemSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->faqCollections() as $slug => $faqData) {
            $collection = Collection::query()->where('slug', $slug)->first();

            if (! $collection) {
                continue;
            }

            $collection->update([
                'faq_heading' => $faqData['heading'],
                'faq_background' => $faqData['background'],
            ]);

            foreach ($faqData['items'] as $item) {
                CollectionFaqItem::query()->updateOrCreate(
                    [
                        'collection_id' => $collection->id,
                        'sort_order' => $item['sort_order'],
                    ],
                    [...$item, 'is_visible' => true],
                );
            }
        }
    }

    /**
     * @return array<string, array{background: string, heading: array<string, string>, items: array<int, array{sort_order: int, question: array<string, string>, answer: array<string, string>}>}>
     */
    private function faqCollections(): array
    {
        return [
            'wide-planks' => [
                'background' => 'primary',
                'heading' => [
                    'en' => 'Questions About the Material',
                    'it' => 'Domande sul materiale',
                    'ru' => 'Вопросы о материале',
                ],
                'items' => [
                    [
                        'sort_order' => 10,
                        'question' => ['en' => 'What makes a naturally dried finish different from UV-cured flooring?'],
                        'answer' => ['en' => "Most wood flooring today is finished through fast industrial UV-curing systems that create a rigid surface film over the wood.\nTavolato Veneto uses a naturally dried finishing process instead — a slower curing method that allows the protective system to integrate more naturally into the wood fiber. The result is a surface with greater visual depth and a more natural aging behavior over time."],
                    ],
                    [
                        'sort_order' => 20,
                        'question' => ['en' => 'Why is precision milling important in wide plank flooring?'],
                        'answer' => ['en' => "Wide plank surfaces require a high level of milling precision to achieve a refined visual continuity across the installation.\nUnlike large industrial production runs calibrated once for mass manufacturing, Tavolato Veneto production is calibrated at the beginning of each individual project. This allows for a more precise board fit with minimal visual gaps between planks."],
                    ],
                    [
                        'sort_order' => 30,
                        'question' => ['en' => 'Do wide planks expand and contract over time?'],
                        'answer' => ['en' => "Wood is a natural material and will always respond to environmental conditions.\nProper material selection, precision milling, engineered construction, and controlled production all contribute to a more stable and predictable long-term behavior — particularly important in wide plank formats."],
                    ],
                    [
                        'sort_order' => 40,
                        'question' => ['en' => 'Can I choose different material selections for the same finish?'],
                        'answer' => ['en' => "Yes. Most finishes are available in different material selections, including Select, Balanced, and Character grades.\nThis allows designers and homeowners to choose the desired balance of movement, knot presence, tonal variation, and overall visual character while maintaining the same finish direction."],
                    ],
                    [
                        'sort_order' => 50,
                        'question' => ['en' => 'What is the difference between Select, Balanced, and Character?'],
                        'answer' => ['en' => "Select offers the most uniform visual appearance with minimal tonal movement and fewer natural markings.\nBalanced introduces a more natural variation while maintaining an overall refined appearance.\nCharacter embraces stronger grain movement, tonal contrast, and a more expressive material personality."],
                    ],
                    [
                        'sort_order' => 60,
                        'question' => ['en' => 'Are custom plank dimensions available?'],
                        'answer' => ['en' => 'Yes. In addition to standard formats, custom widths and lengths may be produced depending on the scope and technical requirements of the project.'],
                    ],
                    [
                        'sort_order' => 70,
                        'question' => ['en' => 'Why do Tavolato Veneto wide planks feel visually calmer?'],
                        'answer' => ['en' => 'The combination of sapwood-free selection, controlled tonal consistency, precision milling, and naturally dried finishes creates a more cohesive surface with reduced visual interruption across the installation.'],
                    ],
                ],
            ],
            'parquet-patterns' => [
                'background' => 'secondary',
                'heading' => [
                    'en' => 'Questions About Parquet & Patterns',
                    'it' => 'Domande su parquet e motivi',
                    'ru' => 'Вопросы о паркете и узорах',
                ],
                'items' => [
                    [
                        'sort_order' => 10,
                        'question' => ['en' => 'Can chevron, herringbone, and wide planks be matched within the same project?'],
                        'answer' => ['en' => "Yes. Chevron, herringbone, wide planks, stair components, and custom geometries can all be produced together within the same project batch and finish cycle.\nThis allows for greater continuity in tone, texture, and overall material character across different applications throughout the interior."],
                    ],
                    [
                        'sort_order' => 20,
                        'question' => ['en' => 'Why is same-batch production important for patterned flooring?'],
                        'answer' => ['en' => "Patterned wood flooring becomes significantly more refined when all elements share the same tonal direction and finish consistency.\nProducing the material simultaneously helps avoid visual discrepancies that can occur when patterns and planks are manufactured separately."],
                    ],
                    [
                        'sort_order' => 30,
                        'question' => ['en' => 'What makes precision cutting important in parquet flooring?'],
                        'answer' => ['en' => "Geometric flooring relies on exact alignment, scale, and proportion.\nTavolato Veneto parquet elements are precision cut to create cleaner transitions and more balanced geometry throughout the installation — particularly important in chevron, herringbone, and custom pattern layouts."],
                    ],
                    [
                        'sort_order' => 40,
                        'question' => ['en' => 'Are custom parquet geometries available?'],
                        'answer' => ['en' => 'Yes. In addition to traditional chevron and herringbone, custom parquet layouts and architectural geometries may be developed depending on the project requirements.'],
                    ],
                    [
                        'sort_order' => 50,
                        'question' => ['en' => 'What is the difference between chevron and herringbone?'],
                        'answer' => ['en' => "Chevron creates a continuous directional point through angled board cuts, resulting in a more linear and architectural appearance.\nHerringbone uses perpendicular board placement to create a more classic interlocking rhythm with greater visual movement."],
                    ],
                    [
                        'sort_order' => 60,
                        'question' => ['en' => 'Can parquet patterns be produced in different scales?'],
                        'answer' => ['en' => 'Yes. Pattern proportions, plank dimensions, and layout scale may be adjusted depending on the architecture and proportions of the space.'],
                    ],
                    [
                        'sort_order' => 70,
                        'question' => ['en' => 'Are patterned floors available in the same finishes as wide planks?'],
                        'answer' => ['en' => 'Yes. Most finishes and material selections available for wide planks can also be applied to chevron, herringbone, and custom parquet geometries for cohesive continuity throughout the project.'],
                    ],
                    [
                        'sort_order' => 80,
                        'question' => ['en' => 'Why do Tavolato Veneto parquet floors feel more architectural?'],
                        'answer' => ['en' => 'The combination of controlled proportions, precision milling, naturally dried finishes, and coordinated production creates patterned surfaces that feel more integrated into the architecture rather than purely decorative.'],
                    ],
                ],
            ],
            'wall-panels' => [
                'background' => 'primary',
                'heading' => [
                    'en' => 'Questions About Wall Panels',
                    'it' => 'Domande sui pannelli parete',
                    'ru' => 'Вопросы о стеновых панелях',
                ],
                'items' => [
                    [
                        'sort_order' => 10,
                        'question' => ['en' => 'How are Tavolato Veneto wall panels designed differently from traditional wood paneling?'],
                        'answer' => ['en' => "Each pattern is developed with continuity in mind, allowing the design to transition from board to board with minimal visual interruption.\nThis creates a more cohesive architectural surface rather than a repeated decorative panel effect."],
                    ],
                    [
                        'sort_order' => 20,
                        'question' => ['en' => 'Do the wall panel finishes match the flooring exactly?'],
                        'answer' => ['en' => "Wall panel finishes are coordinated with the flooring collections but are not intended to be exact visual replicas.\nBecause wall applications interact differently with light, texture, and surface depth, the finishes are developed to complement the flooring while maintaining their own architectural character."],
                    ],
                    [
                        'sort_order' => 30,
                        'question' => ['en' => 'Can wall panels be coordinated with flooring and stairs within the same project?'],
                        'answer' => ['en' => 'Yes. Wall panels, flooring, stair components, and parquet patterns can all be developed within coordinated tonal directions for a more unified interior palette.'],
                    ],
                    [
                        'sort_order' => 40,
                        'question' => ['en' => 'Are custom panel dimensions available?'],
                        'answer' => ['en' => "Yes. Wall panel dimensions may be customized depending on the pattern, application, and project requirements.\nThis allows the system to adapt more naturally to architectural proportions and vertical surfaces."],
                    ],
                    [
                        'sort_order' => 50,
                        'question' => ['en' => 'Are flexible wall panel options available?'],
                        'answer' => ['en' => 'Yes. Selected patterns are also available in flexible formats designed for curved walls, columns, and architectural transitions where traditional rigid panels may not be suitable.'],
                    ],
                    [
                        'sort_order' => 60,
                        'question' => ['en' => 'Why is continuity between panels important?'],
                        'answer' => ['en' => "When patterns align naturally from one section to another, the wall surface feels calmer, more intentional, and more integrated into the architecture of the space.\nThis continuity becomes especially important in large-scale residential interiors and custom millwork environments."],
                    ],
                    [
                        'sort_order' => 70,
                        'question' => ['en' => 'Are wall panels produced specifically for each project?'],
                        'answer' => ['en' => 'Yes. Like the flooring collections, wall panels are produced per project in Italy, allowing greater consistency in finish direction, dimensional control, and overall coordination throughout the installation.'],
                    ],
                    [
                        'sort_order' => 80,
                        'question' => ['en' => 'Can wall panels be used beyond accent walls?'],
                        'answer' => ['en' => 'Yes. Depending on the project, the systems may be integrated into full-height architectural walls, ceilings, stair environments, millwork applications, and other custom interior surfaces.'],
                    ],
                ],
            ],
            'stairs-treads' => [
                'background' => 'primary',
                'heading' => [
                    'en' => 'Questions About Stairs & Treads',
                    'it' => 'Domande su scale e gradini',
                    'ru' => 'Вопросы о лестницах и ступенях',
                ],
                'items' => [
                    [
                        'sort_order' => 10,
                        'question' => ['en' => 'Can stair treads be produced in the same finish as the flooring?'],
                        'answer' => ['en' => "Yes. Stair treads, risers, landings, and transitions can be produced in coordinated finishes and material selections alongside the flooring collection.\nThis creates greater visual continuity throughout the architectural space."],
                    ],
                    [
                        'sort_order' => 20,
                        'question' => ['en' => 'Are custom stair dimensions and configurations available?'],
                        'answer' => ['en' => 'Yes. Stair components are produced per project and may be developed in custom dimensions depending on the architectural requirements of the installation.'],
                    ],
                    [
                        'sort_order' => 30,
                        'question' => ['en' => 'Do you offer more architectural stair profiles?'],
                        'answer' => ['en' => 'Yes. In addition to more traditional stair constructions, Tavolato Veneto also produces cleaner architectural profiles designed for contemporary interiors and more minimal transitions.'],
                    ],
                    [
                        'sort_order' => 40,
                        'question' => ['en' => 'Can Tavolato Veneto produce stair solutions for more complex layouts?'],
                        'answer' => ['en' => 'Yes. Curved transitions, larger landings, floating stair conditions, custom nosing details, and more technically complex architectural areas can be developed depending on the project scope.'],
                    ],
                    [
                        'sort_order' => 50,
                        'question' => ['en' => 'Why is stair continuity important in residential interiors?'],
                        'answer' => ['en' => "Stairs are often one of the most visually connected architectural elements within a home.\nWhen flooring and stair components share the same tonal direction, finish character, and material language, the overall environment feels more cohesive and intentional."],
                    ],
                    [
                        'sort_order' => 60,
                        'question' => ['en' => 'Are stair components produced separately from the flooring?'],
                        'answer' => ['en' => 'No. Whenever possible, stair components are developed together with the flooring production to maintain greater consistency in tone, texture, and finish behavior throughout the project.'],
                    ],
                    [
                        'sort_order' => 70,
                        'question' => ['en' => 'What makes architectural stair details feel more refined?'],
                        'answer' => ['en' => 'The combination of precise fabrication, controlled proportions, coordinated finishes, and cleaner transitions creates stair environments that feel more integrated into the architecture rather than added afterward.'],
                    ],
                    [
                        'sort_order' => 80,
                        'question' => ['en' => 'Can stair systems be coordinated with parquet patterns and wall panels?'],
                        'answer' => ['en' => 'Yes. Stair components may be integrated alongside wide planks, chevron, herringbone, and wall panel systems to maintain a cohesive material palette throughout the interior.'],
                    ],
                ],
            ],
            'white-oak-series' => [
                'background' => 'secondary',
                'heading' => [
                    'en' => 'Questions About the White Oak Series',
                    'it' => 'Domande sulla serie rovere bianco',
                    'ru' => 'Вопросы о серии белого дуба',
                ],
                'items' => [
                    [
                        'sort_order' => 10,
                        'question' => ['en' => 'What makes Tavolato Veneto white oak different?'],
                        'answer' => ['en' => "The collection is built around carefully selected European white oak chosen for tonal depth, stability, and long-term material performance.\nRather than sourcing broadly across multiple regions, the material selection is intentionally more controlled to achieve greater consistency in character and appearance throughout the project."],
                    ],
                    [
                        'sort_order' => 20,
                        'question' => ['en' => 'Where does the oak originate from?'],
                        'answer' => ['en' => "Much of the oak used within the collection originates from the Slavonian region, an area historically known for producing high-quality European oak due to its balanced climate and slower, more consistent growth conditions.\nNot all European oak is the same, and regional growing conditions can significantly influence grain character, stability, and overall material behavior over time."],
                    ],
                    [
                        'sort_order' => 30,
                        'question' => ['en' => 'Why does Tavolato Veneto emphasize sapwood-free selections?'],
                        'answer' => ['en' => "Sapwood is the younger outer portion of the tree and naturally contains higher moisture variation and a lighter appearance.\nBy focusing on sapwood-free selections, the surface achieves greater tonal consistency and a more refined visual continuity across the installation."],
                    ],
                    [
                        'sort_order' => 40,
                        'question' => ['en' => 'What does “naturally dried finish” mean?'],
                        'answer' => ['en' => "Unlike fast industrial UV-curing systems that create a rigid surface layer, Tavolato Veneto uses a naturally dried finishing process that allows the protective system to integrate more naturally into the wood fiber.\nThis creates a surface with greater visual depth, a more natural appearance, and enhanced resilience to everyday staining and surface scratching over time."],
                    ],
                    [
                        'sort_order' => 50,
                        'question' => ['en' => 'Why do naturally dried finishes age differently from UV-cured surfaces?'],
                        'answer' => ['en' => "Because the finish integrates more naturally into the wood fiber rather than sitting as a rigid surface film, minor wear tends to blend more softly into the material over time rather than appearing as sharp fractures or white surface marks.\nThis creates a more natural aging behavior and a surface that remains visually balanced through everyday living."],
                    ],
                    [
                        'sort_order' => 60,
                        'question' => ['en' => 'Do naturally dried finishes require professional maintenance?'],
                        'answer' => ['en' => "No. Naturally dried varnished finishes are designed for everyday residential living and do not require periodic professional resurfacing or specialized maintenance programs.\nRoutine care is generally limited to normal cleaning and maintaining proper indoor environmental conditions."],
                    ],
                    [
                        'sort_order' => 70,
                        'question' => ['en' => 'Can the same finish be produced in different material selections?'],
                        'answer' => ['en' => 'Yes. Most finishes are available in Select, Balanced, and Character material selections depending on the desired level of tonal movement, grain expression, and natural variation.'],
                    ],
                    [
                        'sort_order' => 80,
                        'question' => ['en' => 'What is the difference between Select, Balanced, and Character?'],
                        'answer' => ['en' => "Select offers the most uniform visual appearance with reduced variation and fewer natural markings.\nBalanced introduces a more natural grain movement while maintaining an overall refined appearance.\nCharacter embraces stronger variation, expressive grain patterns, and a more natural material personality."],
                    ],
                    [
                        'sort_order' => 90,
                        'question' => ['en' => 'Why is environmental control still important for wood flooring?'],
                        'answer' => ['en' => "Wood is a natural material and will always respond to environmental conditions.\nMaintaining stable interior humidity and temperature levels helps preserve the long-term performance and visual consistency of the flooring system over time."],
                    ],
                ],
            ],
            'geometric-inlays' => [
                'background' => 'primary',
                'heading' => [
                    'en' => 'Questions About Geometric Inlays',
                    'it' => 'Domande sugli intarsi geometrici',
                    'ru' => 'Вопросы о геометрических инкрустациях',
                ],
                'items' => [
                    [
                        'sort_order' => 10,
                        'question' => ['en' => 'What are geometric inlays?'],
                        'answer' => ['en' => "Geometric inlays are custom wood floor compositions developed through repeated architectural forms, patterns, and directional layouts.\nRather than functioning as decorative inserts alone, they are designed to become part of the overall architectural language of the interior."],
                    ],
                    [
                        'sort_order' => 20,
                        'question' => ['en' => 'Can geometric inlays be coordinated with wide planks and parquet patterns?'],
                        'answer' => ['en' => "Yes. Geometric inlays can be developed alongside wide planks, chevron, herringbone, stair components, and other architectural surfaces within the same coordinated finish direction.\nThis creates greater continuity throughout the project rather than isolated decorative moments."],
                    ],
                    [
                        'sort_order' => 30,
                        'question' => ['en' => 'Are custom geometric designs available?'],
                        'answer' => ['en' => 'Yes. In addition to standard layouts, custom geometries and pattern developments may be created depending on the scale and architectural requirements of the project.'],
                    ],
                    [
                        'sort_order' => 40,
                        'question' => ['en' => 'Why is precision cutting important in geometric flooring?'],
                        'answer' => ['en' => "Geometric flooring relies on exact proportion, clean intersections, and consistent alignment between individual elements.\nPrecision cutting allows the pattern to feel visually balanced and more integrated into the architecture of the space."],
                    ],
                    [
                        'sort_order' => 50,
                        'question' => ['en' => 'Can geometric inlays be produced in different scales?'],
                        'answer' => ['en' => 'Yes. Pattern dimensions and proportions may be adjusted depending on the size of the room, ceiling height, sightlines, and overall architectural composition.'],
                    ],
                    [
                        'sort_order' => 60,
                        'question' => ['en' => 'Are geometric inlays produced separately from the flooring?'],
                        'answer' => ['en' => 'No. Whenever possible, geometric patterns are produced together with the surrounding flooring material to maintain greater consistency in tone, finish behavior, and overall material character.'],
                    ],
                    [
                        'sort_order' => 70,
                        'question' => ['en' => 'What makes Tavolato Veneto geometric flooring feel more architectural?'],
                        'answer' => ['en' => 'The combination of controlled proportions, naturally dried finishes, precision fabrication, and coordinated production creates patterns that feel intentional and integrated rather than overly decorative.'],
                    ],
                    [
                        'sort_order' => 80,
                        'question' => ['en' => 'Can geometric inlays be used in contemporary interiors?'],
                        'answer' => ['en' => 'Yes. While rooted in traditional parquet craftsmanship, geometric layouts can also be interpreted in a more minimal and contemporary way through simplified proportions, tonal consistency, and cleaner transitions between elements.'],
                    ],
                ],
            ],
        ];
    }
}
