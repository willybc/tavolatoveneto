@props(['section' => null, 'items' => collect()])

@php
    $locale = app()->getLocale();
    $headline = data_get($section?->headline, $locale) ?: __('site.for_who.headline');
    $fallbackAudiences = collect([
        [
            'number' => '01',
            'title' => __('site.for_who.items.material.title'),
            'body' => __('site.for_who.items.material.body'),
            'bullets' => __('site.for_who.items.material.bullets'),
            'cta' => __('site.for_who.items.material.cta'),
            'cta_url' => '#trade',
        ],
        [
            'number' => '02',
            'title' => __('site.for_who.items.specification.title'),
            'body' => __('site.for_who.items.specification.body'),
            'bullets' => __('site.for_who.items.specification.bullets'),
            'cta' => __('site.for_who.items.specification.cta'),
            'cta_url' => '#trade',
        ],
        [
            'number' => '03',
            'title' => __('site.for_who.items.production.title'),
            'body' => __('site.for_who.items.production.body'),
            'bullets' => __('site.for_who.items.production.bullets'),
            'cta' => __('site.for_who.items.production.cta'),
            'cta_url' => '#trade',
        ],
    ]);

    $audiences = $items->isNotEmpty()
        ? $items->map(fn ($item): array => [
            'number' => $item->display_number,
            'title' => data_get($item->title, $locale) ?: '',
            'body' => data_get($item->body, $locale) ?: '',
            'bullets' => data_get($item->bullets, $locale) ?: [],
            'cta' => data_get($item->cta_label, $locale) ?: '',
            'cta_url' => $item->cta_url ?: '#trade',
        ])
        : $fallbackAudiences;
@endphp

<section id="about-us" class="border-b border-surface-dark bg-surface px-6 py-24 md:px-12 lg:px-[65px] lg:py-[150px]">
    <div class="mx-auto mb-16 w-full max-w-[1280px] lg:mb-[90px]">
        <h2 class="max-w-[760px] font-serif text-[56px] font-medium leading-[0.95] text-surface-dark sm:text-[72px] lg:text-[96px]">
            {{ $headline }}
        </h2>
    </div>

    <div class="mx-auto grid w-full max-w-[1280px] gap-12 lg:grid-cols-3 lg:gap-0">
        @foreach ($audiences as $audience)
            <article class="flex flex-col border-surface-dark/10 lg:min-h-[610px] lg:px-[60px] {{ ! $loop->first ? 'lg:border-l' : '' }}">
                <p class="font-serif text-[65px] uppercase leading-none text-surface-dark/30">
                    {{ $audience['number'] }}
                </p>

                <h2 class="mt-10 whitespace-pre-line font-serif text-[40px] font-semibold italic leading-[1.12] text-surface-dark">
                    {{ $audience['title'] }}
                </h2>

                <div class="mt-10 flex-1 font-alt text-xl leading-[1.5] text-surface-dark">
                    <p class="whitespace-pre-line">{{ $audience['body'] }}</p>

                    <ul class="mt-6 list-disc space-y-1 pl-7">
                        @foreach ($audience['bullets'] as $bullet)
                            <li>{{ $bullet }}</li>
                        @endforeach
                    </ul>
                </div>

                <a href="{{ $audience['cta_url'] }}" class="mt-10 inline-block font-alt text-base uppercase leading-none tracking-[0.15em] text-accent-deep underline underline-offset-4 transition-colors hover:text-accent">
                    {{ $audience['cta'] }} &rarr;
                </a>
            </article>
        @endforeach
    </div>
</section>
