@props(['finish' => null])

@php
    $locale = app()->getLocale();
@endphp

<section class="lg:px-[40px] xl:px-[65px] lg:[background:linear-gradient(to_right,var(--color-surface-secondary)_50%,var(--color-surface-dark)_50%)]">
    <div class="mx-auto w-full max-w-[1280px] lg:grid lg:grid-cols-2">
        <div class="min-w-0 bg-surface-secondary px-6 py-24 text-surface-dark md:px-12 lg:min-h-[1092px] lg:pl-0 lg:pr-[80px] lg:py-[150px]">
            <div class="flex w-full flex-col gap-[50px]">
                <p class="font-alt text-base uppercase leading-none tracking-[0.15em]">
                    {{ data_get($finish?->eyebrow, $locale) }}
                </p>

                <h2 class="font-serif text-[58px] font-medium leading-[0.95] sm:text-[76px] xl:text-[95px] xl:leading-[0.95]">
                    <span>{{ data_get($finish?->headline_first, $locale) }}</span>
                    <span class="italic text-accent-deep">{{ data_get($finish?->headline_emphasis, $locale) }}</span>
                    <span>{{ data_get($finish?->headline_rest, $locale) }}</span>
                </h2>

                <div class="font-alt text-[22px] leading-[1.7] md:text-[25px] md:leading-[2]">
                    {!! nl2br(e(data_get($finish?->body, $locale))) !!}
                </div>
            </div>
        </div>

        <div class="min-w-0 bg-surface-dark px-6 py-24 text-surface-tertiary md:px-12 lg:min-h-[1092px] lg:pl-[80px] lg:pr-0 lg:pb-[150px] lg:pt-[220px]">
            <div class="flex w-full flex-col gap-16 lg:gap-20">
                <h3 class="font-serif text-[42px] font-semibold italic leading-[1.12] sm:text-[50px] lg:text-[58px]">
                    {{ data_get($finish?->process_headline, $locale) }}
                </h3>

                <div class="font-alt text-[22px] leading-[1.7] md:text-[25px] md:leading-[2]">
                    {!! nl2br(e(data_get($finish?->process_body, $locale))) !!}
                </div>
            </div>
        </div>
    </div>
</section>
