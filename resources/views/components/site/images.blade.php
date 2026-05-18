@props(['items' => collect()])

@php
    $locale = app()->getLocale();
    $fallbackItems = collect([
        [
            'image_path' => 'images/gallery/1920x1000_carrousel_home_1_luxury-wood-flooring-naples-fl.webp',
            'alt_text' => [],
            'layout_variant' => 'featured',
            'image_position' => 'h-[135.16%] w-[112.5%] left-0 top-[-19.41%] object-cover',
        ],
        [
            'image_path' => 'images/gallery/900x900_carrousel_collections_wideplanks_3_italian-crafted-wood-flooring.webp',
            'alt_text' => [],
            'layout_variant' => 'standard',
            'image_position' => 'inset-0 size-full object-cover',
        ],
        [
            'image_path' => 'images/gallery/900x900_carrousel_collections_all_1_luxury-wood-flooring-collections.webp',
            'alt_text' => [],
            'layout_variant' => 'standard',
            'image_position' => 'h-[169.88%] w-[106.36%] left-[-2.54%] top-[-40.02%] object-cover',
        ],
        [
            'image_path' => 'images/gallery/900x900_carrousel_collections_all_4_architectural-specification-flooring.webp',
            'alt_text' => [],
            'layout_variant' => 'standard',
            'image_position' => 'h-[160.41%] w-full left-0 top-[-36.29%] object-cover',
        ],
    ]);

    $galleryItems = $items->isNotEmpty()
        ? $items->map(fn ($item): array => [
            'image_path' => $item->image_path,
            'alt_text' => $item->alt_text ?? [],
            'layout_variant' => $item->layout_variant,
            'image_position' => $item->image_position,
        ])
        : $fallbackItems;

    $featuredIndex = $galleryItems->search(fn (array $item): bool => $item['layout_variant'] === 'featured');
    $featuredIndex = $featuredIndex === false ? 0 : $featuredIndex;
    $featured = $galleryItems->get($featuredIndex);
    $secondaryItems = $galleryItems
        ->except([$featuredIndex])
        ->values()
        ->take(3);
    $featuredImageClass = $featured['image_position'] ?: 'h-[135.16%] w-[112.5%] left-0 top-[-19.41%] object-cover';
    $secondaryImageClasses = [
        'inset-0 size-full object-cover',
        'h-[169.88%] w-[106.36%] left-[-2.54%] top-[-40.02%] object-cover',
        'h-[160.41%] w-full left-0 top-[-36.29%] object-cover',
    ];
    $imageClass = function (?string $value, string $default): string {
        if (blank($value)) {
            return $default;
        }

        return str_starts_with($value, 'object-')
            ? "inset-0 size-full object-cover {$value}"
            : $value;
    };
@endphp

<section class="bg-surface-dark">
    <div class="grid gap-2.5">
        @if ($featured)
            <div class="relative h-[520px] overflow-hidden lg:h-[800px]">
                <img
                    src="{{ \App\Support\PublicImage::url($featured['image_path'], 'images/gallery/1920x1000_carrousel_home_1_luxury-wood-flooring-naples-fl.webp') }}"
                    alt="{{ data_get($featured['alt_text'], $locale) ?: '' }}"
                    class="absolute max-w-none {{ $imageClass($featuredImageClass, 'h-[135.16%] w-[112.5%] left-0 top-[-19.41%] object-cover') }}"
                >
            </div>
        @endif

        <div class="grid gap-2.5 md:grid-cols-3">
            @foreach ($secondaryItems as $image)
                <div class="relative h-[320px] overflow-hidden lg:h-[394px]">
                    <img
                        src="{{ \App\Support\PublicImage::url($image['image_path'], 'images/gallery/900x900_carrousel_collections_wideplanks_3_italian-crafted-wood-flooring.webp') }}"
                        alt="{{ data_get($image['alt_text'], $locale) ?: '' }}"
                        class="absolute max-w-none {{ $imageClass($image['image_position'], $secondaryImageClasses[$loop->index]) }}"
                    >
                </div>
            @endforeach
        </div>
    </div>
</section>
