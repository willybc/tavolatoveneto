@props(['tradeAccess' => null])

@php
    $locale = app()->getLocale();
    $items = data_get($tradeAccess?->items, $locale) ?: __('site.trade_access.items');
@endphp

<section id="trade" class="grid bg-surface-dark lg:grid-cols-2">
    <div class="flex min-h-[520px] flex-col justify-start bg-surface-dark px-6 py-20 text-surface-tertiary sm:px-10 sm:py-24 lg:min-h-[760px] lg:px-20 lg:py-[150px]">
        <p class="font-alt text-[16px] font-normal uppercase leading-none tracking-[0.15em]">
            {{ data_get($tradeAccess?->eyebrow, $locale) ?: __('site.trade_access.eyebrow') }}
        </p>

        <h2 class="mt-8 max-w-[640px] font-serif text-[64px] font-medium leading-[0.92] tracking-normal sm:text-[82px] lg:text-[100px]">
            {{ data_get($tradeAccess?->headline_prefix, $locale) ?: __('site.trade_access.headline_prefix') }}
            <span class="italic text-accent-deep">{{ data_get($tradeAccess?->headline_emphasis, $locale) ?: __('site.trade_access.headline_emphasis') }}</span>{{ data_get($tradeAccess?->headline_suffix, $locale) ?: __('site.trade_access.headline_suffix') }}
        </h2>
    </div>

    <div class="flex flex-col gap-14 bg-surface-secondary px-6 py-20 text-surface-dark sm:px-10 sm:py-24 lg:min-h-[760px] lg:px-20 lg:py-[150px]">
        <p class="max-w-[560px] font-alt text-[22px] font-normal leading-[1.8] tracking-normal sm:text-[25px] sm:leading-[2]">
            {{ data_get($tradeAccess?->body, $locale) ?: __('site.trade_access.body') }}
        </p>

        <div class="w-full max-w-[560px] border-y border-surface-dark/20">
            @foreach ($items as $item)
                <div class="flex min-h-[72px] items-center border-b border-surface-dark/20 last:border-b-0 sm:min-h-[86px]">
                    <span class="mr-3 text-[25px] leading-none text-surface-dark/30" aria-hidden="true">&mdash;</span>
                    <p class="font-alt text-[18px] font-normal uppercase leading-snug tracking-normal sm:text-[25px]">
                        {{ $item }}
                    </p>
                </div>
            @endforeach
        </div>

        <a href="{{ $tradeAccess?->cta_url ?: '#contact' }}" class="font-alt text-[16px] font-normal uppercase leading-none tracking-[0.15em] text-accent-deep underline decoration-accent-deep/60 underline-offset-4">
            {{ data_get($tradeAccess?->cta_label, $locale) ?: __('site.trade_access.cta') }} &rarr;
        </a>
    </div>
</section>
