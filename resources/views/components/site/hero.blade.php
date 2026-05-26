@props([
    'hero' => null,
])

@php
    $locale = app()->getLocale();
    $imagePath = $hero?->image_path ?: 'images/home/1920x1200_home_naturally-dried-wood-flooring-naples.webp';
    $imageUrl = \App\Support\PublicImage::url($imagePath, 'images/home/1920x1200_home_naturally-dried-wood-flooring-naples.webp');
    $ctaUrl = $hero?->cta_url ?: route('trade');
@endphp

<section class="relative flex min-h-[calc(100svh-80px)] overflow-hidden bg-surface-dark px-6 pb-16 pt-32 text-surface-tertiary md:px-12 lg:px-[80px] lg:pb-[150px] lg:pt-0">
    <div class="absolute inset-0">
        <picture class="absolute inset-0 size-full">
            @if ($hero?->mobile_image_path)
                <source media="(max-width: 1023px)" srcset="{{ \App\Support\PublicImage::url($hero->mobile_image_path, '') }}">
            @endif
            <img
                src="{{ $imageUrl }}"
                alt=""
                class="absolute inset-0 size-full max-w-none object-cover object-center"
            >
        </picture>
        <div class="absolute inset-x-0 bottom-0 h-2/3 bg-gradient-to-t from-surface-dark/20 to-transparent"></div>
    </div>

    <div class="relative z-10 mx-auto flex w-full max-w-[1280px] flex-col justify-end gap-12 lg:flex-row lg:items-end lg:justify-between">
        <div class="max-w-[499px]">
            <p class="font-alt text-base uppercase leading-none tracking-[0.15em]">
                {{ data_get($hero?->eyebrow, $locale) }}
            </p>

            <h1 class="mt-5 font-serif text-[48px] font-medium leading-[0.92] md:text-[88px] lg:text-[85px] lg:leading-none">
                <span class="block">{{ data_get($hero?->headline_prefix, $locale) }}</span>
                <span class="block italic">{{ data_get($hero?->headline_emphasis, $locale) }}</span>
                <span class="block italic">{{ data_get($hero?->headline_suffix, $locale) }}</span>
            </h1>
        </div>

        <div class="flex max-w-[450px] flex-col items-start gap-10 font-alt text-left lg:items-end lg:gap-[50px] lg:text-right">
            <p class="whitespace-pre-line text-lg leading-[1.5] md:text-xl md:leading-[1.5]">
                {{ data_get($hero?->body, $locale) }}
            </p>

            <a href="{{ $ctaUrl }}" class="hidden text-base uppercase leading-none tracking-[0.15em] underline underline-offset-4 transition-colors hover:text-accent-soft lg:inline">
                {{ data_get($hero?->cta_label, $locale) }} &rarr;
            </a>
        </div>
    </div>
</section>
