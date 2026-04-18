@props([
    'material' => null,
    'items' => collect(),
])

@php
    $locale = app()->getLocale();
    $fallbackMaterials = collect([
        [
            'image' => 'images/materials/planks.png',
            'label' => __('site.materials.items.planks'),
            'class' => 'object-cover object-[50%_33%]',
        ],
        [
            'image' => 'images/materials/chevron.png',
            'label' => __('site.materials.items.chevron'),
            'class' => 'object-cover object-[50%_55%]',
        ],
        [
            'image' => 'images/materials/stair.png',
            'label' => __('site.materials.items.stair'),
            'class' => 'object-cover object-[50%_50%]',
        ],
        [
            'image' => 'images/materials/wall.png',
            'label' => __('site.materials.items.wall'),
            'class' => 'object-cover object-[50%_30%]',
        ],
    ]);

    $materials = $items->isNotEmpty()
        ? $items->map(fn ($item) => [
            'image' => $item->image_path,
            'label' => data_get($item->title, $locale),
            'class' => 'object-cover '.$item->image_position,
        ])
        : $fallbackMaterials;
@endphp

<section class="bg-surface px-6 py-24 md:px-12 lg:px-[65px] lg:py-[150px]">
    <div class="mx-auto w-full max-w-[1280px]">
        <div class="max-w-[1280px] text-surface-dark">
            <h2 class="font-serif text-[42px] font-semibold italic leading-none md:text-[56px] lg:text-[65px]">
                {{ data_get($material?->headline, $locale) ?: __('site.materials.headline') }}
            </h2>

            <p class="mt-8 max-w-[980px] whitespace-pre-line font-alt text-base uppercase leading-normal tracking-[0.15em]">
                {{ data_get($material?->body, $locale) ?: __('site.materials.body') }}
            </p>
        </div>

        <div class="mt-16 grid gap-5 sm:grid-cols-2 lg:mt-20 lg:grid-cols-4">
            @foreach ($materials as $material)
                <article class="group relative flex min-h-[460px] overflow-hidden lg:h-[650px]">
                    <img
                        src="{{ \App\Support\PublicImage::url($material['image'], 'images/materials/planks.png') }}"
                        alt=""
                        class="absolute inset-0 size-full max-w-none transition-transform duration-700 group-hover:scale-105 {{ $material['class'] }}"
                    >
                    <div class="absolute inset-0 bg-black/5"></div>

                    <div class="relative z-10 mt-auto w-full px-8 pb-16 text-center text-surface">
                        <h3 class="font-alt text-[32px] uppercase leading-none tracking-[0.15em] md:text-[35px]">
                            {{ $material['label'] }}
                        </h3>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
