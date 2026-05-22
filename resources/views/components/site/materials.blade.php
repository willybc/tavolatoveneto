@props([
    'material' => null,
    'items' => collect(),
])

@php
    $locale = app()->getLocale();
    $materials = $items->map(fn ($item) => [
        'image' => $item->image_path,
        'label' => data_get($item->title, $locale),
        'url' => $item->cta_url ?: route('collections'),
        'class' => 'object-cover '.$item->image_position,
    ]);
@endphp

<section class="border-b border-surface-dark/20 bg-surface px-6 py-24 md:px-12 lg:px-[65px] lg:py-[150px]">
    <div class="mx-auto w-full max-w-[1280px]">
        <div class="max-w-[1280px] text-surface-dark">
            <h2 class="font-serif text-[42px] font-semibold italic leading-none md:text-[56px] lg:text-[65px]">
                {{ data_get($material?->headline, $locale) }}
            </h2>

            <p class="mt-8 whitespace-pre-line font-alt text-base uppercase leading-normal tracking-[0.15em]">
                {{ data_get($material?->body, $locale) }}
            </p>
        </div>

        <div class="mt-16 grid gap-5 sm:grid-cols-2 lg:mt-20 lg:grid-cols-4">
            @foreach ($materials as $material)
                <a href="{{ $material['url'] }}" class="group relative flex min-h-[460px] overflow-hidden bg-surface-dark lg:h-[650px]">
                    <img
                        src="{{ \App\Support\PublicImage::url($material['image'], 'images/materials/800x1200_card_vertical_planks_engineered-european-oak-flooring.webp') }}"
                        alt=""
                        class="absolute inset-0 size-full max-w-none transition-transform duration-[1200ms] ease-out group-hover:scale-110 group-hover:brightness-105 {{ $material['class'] }}"
                    >
                    <div class="absolute inset-0 bg-black/5 transition-colors duration-700 group-hover:bg-accent-deep/10"></div>
                    <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-surface-dark/45 to-transparent opacity-80 transition-opacity duration-700 group-hover:opacity-100"></div>

                    <div class="relative z-10 mt-auto w-full px-8 pb-16 text-center text-surface transition-transform duration-700 ease-out group-hover:-translate-y-3">
                        <h3 class="font-alt text-[25px] uppercase leading-none tracking-[0.1em] transition-[letter-spacing] duration-700 group-hover:tracking-[0.16em]">
                            {{ $material['label'] }}
                        </h3>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
