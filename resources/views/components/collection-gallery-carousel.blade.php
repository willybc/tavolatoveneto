@props([
    'images',
])

@php
    $locale = app()->getLocale();
    $fallbackLocale = config('app.fallback_locale');
    $localized = fn ($value): string => data_get($value, $locale) ?: data_get($value, $fallbackLocale) ?: '';
    $galleryItems = collect($images)
        ->map(function ($image) use ($localized): array {
            if (is_string($image)) {
                return [
                    'slide_src' => \App\Support\PublicImage::url($image, 'images/collections/page-gallery/1920x1000_carrousel_collections_all_1_luxury-wood-flooring-collections.webp'),
                    'thumbnail_src' => \App\Support\PublicImage::url($image, 'images/collections/page-gallery/900x900_carrousel_collections_all_1_luxury-wood-flooring-collections.webp'),
                    'alt' => '',
                ];
            }

            return [
                'slide_src' => \App\Support\PublicImage::url($image->image_path, 'images/collections/page-gallery/1920x1000_carrousel_collections_all_1_luxury-wood-flooring-collections.webp'),
                'thumbnail_src' => \App\Support\PublicImage::url($image->thumbnail_image_path ?: $image->image_path, 'images/collections/page-gallery/900x900_carrousel_collections_all_1_luxury-wood-flooring-collections.webp'),
                'alt' => $localized($image->alt_text),
            ];
        })
        ->filter(fn (array $slide): bool => $slide['slide_src'] !== '')
        ->values();
    $slides = $galleryItems->values();
    $thumbnails = $galleryItems->take(4)->values();
@endphp

@if ($slides->isNotEmpty())
    <section class="bg-surface-dark" data-collection-carousel>
        <div class="relative h-[560px] overflow-hidden md:h-[800px]">
            @foreach ($slides as $slide)
                <img
                    src="{{ $slide['slide_src'] }}"
                    alt="{{ $slide['alt'] }}"
                    class="{{ $loop->first ? 'opacity-100' : 'opacity-0' }} absolute inset-0 size-full object-cover object-center transition-opacity duration-300"
                    data-carousel-slide
                >
            @endforeach

            @if ($slides->count() > 1)
                <div class="absolute bottom-16 left-1/2 flex -translate-x-1/2 items-center gap-6">
                    @foreach ($slides as $slide)
                        <button
                            type="button"
                            class="{{ $loop->first ? 'size-5 border-2 border-transparent bg-surface' : 'size-4 border-2 border-surface/80 bg-transparent' }} block rounded-full appearance-none transition-colors focus:outline-none focus-visible:outline-none focus-visible:ring-0"
                            aria-label="Show image {{ $loop->iteration }}"
                            data-carousel-dot
                        ></button>
                    @endforeach
                </div>
            @endif
        </div>

        @if ($thumbnails->isNotEmpty())
            <div class="grid gap-2.5 border-t border-surface bg-surface pt-2.5 md:grid-cols-4">
                @foreach ($thumbnails as $thumbnail)
                    <button
                        type="button"
                        class="relative aspect-square cursor-pointer overflow-hidden appearance-none focus:outline-none focus-visible:outline-none focus-visible:ring-0"
                        aria-label="Show image {{ $loop->iteration }}"
                        data-carousel-thumbnail
                    >
                        <img
                            src="{{ $thumbnail['thumbnail_src'] }}"
                            alt="{{ $thumbnail['alt'] }}"
                            class="absolute inset-0 size-full object-cover object-center"
                        >
                        <div class="absolute inset-0"></div>
                    </button>
                @endforeach
            </div>
        @endif
    </section>
@endif
