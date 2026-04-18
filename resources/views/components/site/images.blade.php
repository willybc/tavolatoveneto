@props(['items' => collect()])

@php
    $locale = app()->getLocale();
    $fallbackItems = collect([
        [
            'image_path' => 'images/gallery/kitchen.png',
            'alt_text' => [],
            'layout_variant' => 'featured',
            'image_position' => 'object-center',
        ],
        [
            'image_path' => 'images/gallery/dining.png',
            'alt_text' => [],
            'layout_variant' => 'standard',
            'image_position' => 'object-center',
        ],
        [
            'image_path' => 'images/gallery/stairs.png',
            'alt_text' => [],
            'layout_variant' => 'standard',
            'image_position' => 'object-[50%_58%]',
        ],
        [
            'image_path' => 'images/gallery/wall.png',
            'alt_text' => [],
            'layout_variant' => 'standard',
            'image_position' => 'object-[50%_55%]',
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
        ->values();
@endphp

<section class="bg-surface-dark">
    <div class="grid gap-2.5">
        @if ($featured)
            <div class="relative h-[520px] overflow-hidden lg:h-[800px]">
                <img
                    src="{{ \App\Support\PublicImage::url($featured['image_path'], 'images/gallery/kitchen.png') }}"
                    alt="{{ data_get($featured['alt_text'], $locale) ?: '' }}"
                    class="absolute inset-0 size-full max-w-none object-cover {{ $featured['image_position'] }}"
                >
            </div>
        @endif

        <div class="grid gap-2.5 md:grid-cols-3">
            @foreach ($secondaryItems as $image)
                <div class="relative h-[320px] overflow-hidden lg:h-[390px]">
                    <img
                        src="{{ \App\Support\PublicImage::url($image['image_path'], 'images/gallery/dining.png') }}"
                        alt="{{ data_get($image['alt_text'], $locale) ?: '' }}"
                        class="absolute inset-0 size-full max-w-none object-cover {{ $image['image_position'] }}"
                    >
                </div>
            @endforeach
        </div>
    </div>
</section>
