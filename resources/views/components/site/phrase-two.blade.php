@props(['phrase' => null])

@php
    $locale = app()->getLocale();
@endphp

<section class="bg-surface px-6 py-20 sm:px-10 sm:py-24 lg:px-[65px] lg:py-[150px]">
    <div class="mx-auto w-full max-w-[1280px]">
        <div class="flex w-full flex-col gap-5">
            <p class="font-alt text-[16px] font-normal uppercase leading-none tracking-[0.15em] text-surface-dark">
                {{ data_get($phrase?->eyebrow, $locale) }}
            </p>

            <div class="flex flex-col gap-10 justify-between lg:flex-row lg:items-end lg:gap-[10px]">
                <h2 class="w-full font-serif text-[64px] font-medium leading-[0.94] tracking-normal text-surface-dark sm:text-[82px] lg:max-w-[766px] lg:text-[100px] lg:leading-[1]">{{ data_get($phrase?->headline_first, $locale) }}<br>{{ data_get($phrase?->headline_second, $locale) }}<br>{{ data_get($phrase?->headline_third_prefix, $locale) }} <span class="italic text-accent-deep">{{ data_get($phrase?->highlight_text, $locale) }}</span>.</h2>

                <div class="font-alt text-left text-[16px] font-normal uppercase leading-normal tracking-[0.15em] text-surface-dark sm:text-right lg:w-[504px] lg:shrink-0">
                    <p class="font-medium">{{ data_get($phrase?->note_first, $locale) }}</p>
                    <p>{{ data_get($phrase?->note_second, $locale) }}</p>
                    <p>{{ data_get($phrase?->note_third, $locale) }}</p>
                </div>
            </div>
        </div>
    </div>
</section>
