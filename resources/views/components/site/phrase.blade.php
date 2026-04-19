@props(['phrase' => null])

@php
    $locale = app()->getLocale();
@endphp

<section class="flex min-h-[360px] items-center justify-center border-b border-surface-dark bg-surface px-6 py-24 md:min-h-[500px] md:px-12 lg:px-[100px]">
    <p class="max-w-[1241px] text-center font-serif text-[42px] font-medium italic leading-[1.05] text-surface-dark md:text-[64px] lg:text-[80px] lg:leading-none">
        <span>{{ data_get($phrase?->start_text, $locale) ?: __('site.phrase.start') }}</span>
        <span class="text-accent-deep">{{ data_get($phrase?->highlight_text, $locale) ?: __('site.phrase.highlight') }}</span>
        <span>{{ data_get($phrase?->end_text, $locale) ?: __('site.phrase.end') }}</span>
    </p>
</section>
