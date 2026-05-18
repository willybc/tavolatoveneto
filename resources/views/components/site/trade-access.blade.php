@props(['tradeAccess' => null])

@php
    $locale = app()->getLocale();
    $items = data_get($tradeAccess?->items, $locale) ?: [];
@endphp

<section id="trade" class="grid bg-surface-dark lg:grid-cols-2">
    <div class="flex min-h-[520px] flex-col justify-start bg-surface-dark px-6 py-20 text-surface-tertiary sm:px-10 sm:py-24 lg:min-h-[1217px] lg:px-20 lg:py-[150px]">
        <p class="font-alt text-[16px] font-normal uppercase leading-none tracking-[0.15em]">
            {{ data_get($tradeAccess?->eyebrow, $locale) }}
        </p>

        <h2 class="mt-5 max-w-[637px] font-serif text-[64px] font-medium leading-none tracking-normal sm:text-[82px] lg:text-[100px]">
            {{ data_get($tradeAccess?->headline_prefix, $locale) }}
            <span class="italic text-accent-deep">{{ data_get($tradeAccess?->headline_emphasis, $locale) }}</span>{{ data_get($tradeAccess?->headline_suffix, $locale) }}
        </h2>
    </div>

    <div class="flex flex-col gap-20 bg-surface-secondary px-6 py-20 text-surface-dark sm:px-10 sm:py-24 lg:min-h-[1217px] lg:px-20 lg:py-[150px]">
        <p class="max-w-[544px] whitespace-pre-line font-alt text-[22px] font-normal leading-[1.8] tracking-normal sm:text-[25px] sm:leading-[2]">
            {{ data_get($tradeAccess?->body, $locale) }}
        </p>

        <div class="w-full max-w-[590px] border-y border-surface-dark/20">
            @foreach ($items as $item)
                <div class="flex min-h-[72px] items-center border-b border-surface-dark/20 last:border-b-0 sm:min-h-[86px]">
                    <span class="mr-3 shrink-0 text-[25px] leading-none text-surface-dark/30" aria-hidden="true">&mdash;</span>
                    <p class="font-alt text-[18px] font-normal uppercase leading-[1.25] tracking-normal sm:text-[25px] lg:whitespace-nowrap">
                        {{ $item }}
                    </p>
                </div>
            @endforeach
        </div>

        <a href="{{ $tradeAccess?->cta_url ?: route('contact') }}" class="font-alt text-[16px] font-normal uppercase leading-none tracking-[0.15em] text-accent-deep underline decoration-accent-deep/60 underline-offset-4">
            {{ data_get($tradeAccess?->cta_label, $locale) }} &rarr;
        </a>
    </div>
</section>
