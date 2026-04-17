@php
    $collections = [
        [
            'image' => 'images/collections/wide-planks.png',
            'title' => __('site.collections.items.wide_planks.title'),
            'description' => __('site.collections.items.wide_planks.description'),
            'class' => 'lg:col-span-8 lg:row-span-2 lg:h-[782px]',
            'imageClass' => 'object-cover object-center',
            'contentClass' => 'p-8 md:p-12 lg:p-[65px]',
        ],
        [
            'image' => 'images/collections/parquet-patterns.png',
            'title' => __('site.collections.items.parquet.title'),
            'description' => __('site.collections.items.parquet.description'),
            'class' => 'lg:col-span-4 lg:h-[386px]',
            'imageClass' => 'object-cover object-[center_42%]',
            'contentClass' => 'p-8 lg:p-10',
        ],
        [
            'image' => 'images/collections/stairs-surfaces.png',
            'title' => __('site.collections.items.stairs.title'),
            'description' => __('site.collections.items.stairs.description'),
            'class' => 'lg:col-span-4 lg:h-[386px]',
            'imageClass' => 'object-cover object-center',
            'contentClass' => 'p-8 lg:p-10',
        ],
    ];
@endphp

<section id="collections" class="border-b border-surface-dark bg-surface px-6 py-24 md:px-12 lg:px-[65px] lg:py-[150px]">
    <div class="mx-auto w-full max-w-[1280px]">
        <div class="mb-16 flex items-center justify-between gap-8 font-alt text-base uppercase leading-none tracking-[0.15em] md:mb-20">
            <h2 class="text-surface-dark">{{ __('site.collections.eyebrow') }}</h2>
            <a href="#collections" class="text-right text-accent-deep underline underline-offset-4 transition-colors hover:text-accent">
                {{ __('site.collections.cta') }} &rarr;
            </a>
        </div>

        <div class="grid gap-2.5 lg:grid-cols-12">
            @foreach ($collections as $collection)
                <article class="{{ $collection['class'] }} group relative flex min-h-[386px] overflow-hidden">
                    <img
                        src="{{ asset($collection['image']) }}"
                        alt=""
                        class="absolute inset-0 size-full max-w-none transition-transform duration-700 group-hover:scale-105 {{ $collection['imageClass'] }}"
                    >
                    <div class="absolute inset-0 bg-black/10"></div>

                    <div class="relative z-10 mt-auto w-full text-surface-tertiary {{ $collection['contentClass'] }}">
                        <h3 class="font-serif text-[40px] font-semibold italic leading-[0.9]">
                            {!! nl2br(e($collection['title'])) !!}
                        </h3>
                        <p class="mt-[15px] font-alt text-base uppercase leading-none tracking-[0.1em]">
                            {{ $collection['description'] }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
