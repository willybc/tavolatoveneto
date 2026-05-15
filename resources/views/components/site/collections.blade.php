@props([
    'collection' => null,
    'items' => collect(),
])

@php
    $locale = app()->getLocale();
    $defaultLocale = config('app.locale');
    $fallbackLocale = config('app.fallback_locale');
    $localized = fn (mixed $value): ?string => data_get($value, $locale)
        ?: data_get($value, $fallbackLocale)
        ?: (is_string($value) ? $value : null);
    $collections = $items
        ->take(3)
        ->values()
        ->map(function ($item, int $index) use ($defaultLocale, $locale, $localized) {
            $isFeatured = $index === 0;
            $isFirstSideCard = $index === 1;

            return [
                'image' => $item->image_path,
                'title' => $localized($item->title),
                'description' => $localized($item->description),
                'url' => $locale === $defaultLocale
                    ? route('collections.show', ['collection' => $item])
                    : route('localized.collections.show', ['locale' => $locale, 'collection' => $item]),
                'class' => $isFeatured ? 'lg:h-[782px] lg:w-[800px]' : 'lg:h-[386px] lg:w-full',
                'imageClass' => $isFeatured
                    ? 'h-[107.53%] w-[148.04%] max-w-none -left-[18.83%] -top-[7.53%] object-cover'
                    : ($isFirstSideCard ? 'h-[162.35%] w-full max-w-none left-0 -top-[22.88%] object-cover' : 'inset-0 size-full object-cover object-center'),
                'contentClass' => $isFeatured ? 'p-8 md:p-12 lg:px-[65px] lg:pb-[60px]' : 'p-8 lg:px-10 lg:pb-[60px]',
                'overlayClass' => $isFirstSideCard ? 'bg-black/5' : 'bg-transparent',
            ];
        });
    $featuredCollection = $collections->first();
    $sideCollections = $collections->slice(1, 2)->values();
@endphp

<section id="collections" class="border-b border-surface-dark/20 bg-surface px-6 py-24 md:px-12 lg:px-[65px] lg:py-[150px]">
    <div class="mx-auto w-full max-w-[1280px]">
        <div class="mb-16 flex items-center justify-between gap-8 font-alt text-base uppercase leading-none tracking-[0.15em] md:mb-20">
            <h2 class="text-surface-dark">{{ data_get($collection?->eyebrow, $locale) }}</h2>
            <a href="{{ $collection?->cta_url ?: '#collections' }}" class="text-right text-accent-deep underline underline-offset-4 transition-colors hover:text-accent">
                {{ data_get($collection?->cta_label, $locale) }} &rarr;
            </a>
        </div>

        <div class="flex flex-col gap-2.5 lg:flex-row lg:items-end">
            @if ($featuredCollection)
                <a href="{{ $featuredCollection['url'] }}" class="{{ $featuredCollection['class'] }} group relative flex min-h-[386px] overflow-hidden">
                    <img
                        src="{{ \App\Support\PublicImage::url($featuredCollection['image'], 'images/collections/wide-planks.png') }}"
                        alt=""
                        class="absolute transition-transform duration-700 group-hover:scale-105 {{ $featuredCollection['imageClass'] }}"
                    >
                    <div class="absolute inset-0 {{ $featuredCollection['overlayClass'] }}"></div>

                    <div class="relative z-10 mt-auto w-full text-surface-tertiary {{ $featuredCollection['contentClass'] }}">
                        <h3 class="font-serif text-[40px] font-semibold italic leading-[0.9]">
                            {!! nl2br(e($featuredCollection['title'])) !!}
                        </h3>
                        <p class="mt-[15px] font-alt text-base uppercase leading-none tracking-[0.1em]">
                            {{ $featuredCollection['description'] }}
                        </p>
                    </div>
                </a>
            @endif

            <div class="grid gap-2.5 lg:w-[470px]">
                @foreach ($sideCollections as $collection)
                    <a href="{{ $collection['url'] }}" class="{{ $collection['class'] }} group relative flex min-h-[386px] overflow-hidden">
                        <img
                            src="{{ \App\Support\PublicImage::url($collection['image'], 'images/collections/wide-planks.png') }}"
                            alt=""
                            class="absolute transition-transform duration-700 group-hover:scale-105 {{ $collection['imageClass'] }}"
                        >
                        <div class="absolute inset-0 {{ $collection['overlayClass'] }}"></div>

                        <div class="relative z-10 mt-auto w-full text-surface-tertiary {{ $collection['contentClass'] }}">
                            <h3 class="font-serif text-[40px] font-semibold italic leading-[0.88]">
                                {!! nl2br(e($collection['title'])) !!}
                            </h3>
                            <p class="mt-[15px] font-alt text-base uppercase leading-none tracking-[0.1em]">
                                {{ $collection['description'] }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>
