@props([
    'hero' => null,
])

@php
    $locale = app()->getLocale();
    $imagePath = $hero?->image_path ?: 'images/home/hero.png';
    $imageUrl = \App\Support\PublicImage::url($imagePath, 'images/home/hero.png');
    $ctaUrl = $hero?->cta_url ?: '#trade';
@endphp

<section class="relative flex min-h-[calc(100svh-80px)] overflow-hidden bg-surface-dark px-6 pb-16 pt-32 text-surface-tertiary md:px-12 lg:px-[80px] lg:pb-[150px] lg:pt-0">
    <div class="absolute inset-0">
        <img
            src="{{ $imageUrl }}"
            alt=""
            class="absolute left-0 top-[-22%] h-[145%] w-full max-w-none object-cover md:top-[-36%] md:h-[160%] lg:top-[-48%] lg:h-[175%]"
        >
        <div class="absolute inset-0 bg-black/20"></div>
        <div class="absolute inset-0 bg-accent-deep/20"></div>
    </div>

    <div class="relative z-10 mx-auto flex w-full max-w-[1440px] flex-col justify-end gap-16 lg:flex-row lg:items-end lg:justify-between">
        <div class="max-w-[499px]">
            <p class="font-alt text-base uppercase leading-none tracking-[0.15em]">
                {{ data_get($hero?->eyebrow, $locale) ?: __('site.home.eyebrow') }}
            </p>

            <h1 class="mt-5 font-serif text-[72px] font-medium leading-[0.92] md:text-[88px] lg:text-[100px] lg:leading-none">
                <span>{{ data_get($hero?->headline_prefix, $locale) ?: __('site.home.headline_prefix') }}</span>
                <span class="italic">{{ data_get($hero?->headline_emphasis, $locale) ?: __('site.home.headline_emphasis') }}</span>
                <span class="block italic">{{ data_get($hero?->headline_suffix, $locale) ?: __('site.home.headline_suffix') }}</span>
            </h1>
        </div>

        <div class="flex max-w-[450px] flex-col items-start gap-10 font-alt text-left lg:items-end lg:gap-[50px] lg:text-right">
            <p class="text-lg leading-[1.5] md:text-xl md:leading-[1.5]">
                {{ data_get($hero?->body, $locale) ?: __('site.home.body') }}
            </p>

            <a href="{{ $ctaUrl }}" class="text-base uppercase leading-none tracking-[0.15em] underline underline-offset-4 transition-colors hover:text-accent-soft">
                {{ data_get($hero?->cta_label, $locale) ?: __('site.home.cta') }} &rarr;
            </a>
        </div>
    </div>
</section>
