@props(['phrase' => null])

@php
    $locale = app()->getLocale();
@endphp

<section class="bg-surface px-6 py-20 sm:px-10 sm:py-24 lg:px-[65px] lg:py-[150px]">
    <div class="mx-auto flex w-full max-w-[1280px] flex-col gap-5">
        <p class="font-alt text-[16px] font-normal uppercase leading-none tracking-[0.15em] text-surface-dark">
            {{ data_get($phrase?->eyebrow, $locale) ?: __('site.phrase_two.eyebrow') }}
        </p>

        <div class="flex flex-col gap-10 lg:flex-row lg:items-end lg:justify-between">
            <h2 class="max-w-[766px] font-serif text-[64px] font-medium leading-[0.94] tracking-normal text-surface-dark sm:text-[82px] lg:text-[100px] lg:leading-none">
                {{ data_get($phrase?->headline_first, $locale) ?: __('site.phrase_two.headline_first') }}<br>
                {{ data_get($phrase?->headline_second, $locale) ?: __('site.phrase_two.headline_second') }}<br>
                {{ data_get($phrase?->headline_third_prefix, $locale) ?: __('site.phrase_two.headline_third_prefix') }}
                <span class="italic text-accent-deep">{{ data_get($phrase?->highlight_text, $locale) ?: __('site.phrase_two.headline_emphasis') }}</span>.
            </h2>

            <div class="font-alt text-left text-[16px] font-normal uppercase leading-normal tracking-[0.15em] text-surface-dark sm:text-right lg:w-[504px]">
                <p class="font-medium">{{ data_get($phrase?->note_first, $locale) ?: __('site.phrase_two.note_first') }}</p>
                <p>{{ data_get($phrase?->note_second, $locale) ?: __('site.phrase_two.note_second') }}</p>
                <p>{{ data_get($phrase?->note_third, $locale) ?: __('site.phrase_two.note_third') }}</p>
            </div>
        </div>
    </div>
</section>
