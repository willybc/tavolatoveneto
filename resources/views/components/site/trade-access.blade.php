@props(['tradeAccess' => null])

@php
    $locale = app()->getLocale();
    $items = data_get($tradeAccess?->items, $locale) ?: [];
@endphp

<section id="trade" class="lg:px-[40px] xl:px-[65px] lg:[background:linear-gradient(to_right,var(--color-surface-dark)_50%,var(--color-surface-secondary)_50%)]">
    <div class="mx-auto w-full max-w-[1280px] lg:grid lg:grid-cols-2">
        <div class="flex min-h-[520px] min-w-0 flex-col gap-5 bg-surface-dark px-6 py-20 text-surface-tertiary sm:px-10 sm:py-24 lg:min-h-[1217px] lg:gap-5 lg:pl-0 lg:pr-[80px] lg:py-[150px]">
            <p class="font-alt text-[16px] font-normal uppercase leading-none tracking-[0.15em]">
                {{ data_get($tradeAccess?->eyebrow, $locale) }}
            </p>

            <h2 class="w-full font-serif text-[64px] font-medium leading-[1] tracking-normal sm:text-[82px] xl:text-[100px]">
                {{ data_get($tradeAccess?->headline_prefix, $locale) }}
                <span class="italic text-accent-deep">{{ data_get($tradeAccess?->headline_emphasis, $locale) }}</span>{{ data_get($tradeAccess?->headline_suffix, $locale) }}
            </h2>
        </div>

        <div class="flex min-w-0 flex-col gap-20 bg-surface-secondary px-6 py-20 text-surface-dark sm:px-10 sm:py-24 lg:min-h-[1217px] lg:pl-[80px] lg:pr-0 lg:py-[150px]">
            <p class="w-full font-alt text-[22px] font-normal leading-[1.8] tracking-normal sm:text-[25px] sm:leading-[2]">{!! nl2br(e(data_get($tradeAccess?->body, $locale))) !!}</p>

            <div class="w-full border-y border-surface-dark/20">
                @foreach ($items as $item)
                    <div class="flex min-h-[72px] items-center border-b border-surface-dark/20 last:border-b-0 sm:min-h-[86px] lg:min-h-[100px]">
                        <span class="mr-3 shrink-0 text-[25px] leading-none text-surface-dark/30" aria-hidden="true">&mdash;</span>
                        <p class="font-alt text-[18px] font-normal uppercase leading-[1.25] tracking-normal sm:text-[25px]">
                            {{ $item }}
                        </p>
                    </div>
                @endforeach
            </div>

            <a href="{{ $tradeAccess?->cta_url ?: route('contact') }}" class="font-alt text-[16px] font-normal uppercase leading-none tracking-[0.15em] text-accent-deep underline decoration-accent-deep/60 underline-offset-4">
                {{ data_get($tradeAccess?->cta_label, $locale) }} &rarr;
            </a>
        </div>
    </div>
</section>
