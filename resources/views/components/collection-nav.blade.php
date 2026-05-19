@props([
    'collections',
    'active' => null,
])

@php
    $locale = app()->getLocale();
    $fallbackLocale = config('app.fallback_locale');
    $localized = fn ($value): string => data_get($value, $locale) ?: data_get($value, $fallbackLocale) ?: '';
    $indexUrl = route('collections');
@endphp

<section class="bg-surface text-surface-dark">
    <div class="mx-auto flex w-full max-w-[1440px] justify-center lg:overflow-x-auto">
        <nav class="flex w-full flex-col border-t border-surface-dark lg:h-[90px] lg:w-max lg:min-w-[1280px] lg:flex-row lg:items-start lg:justify-center lg:border-l lg:border-t-0" aria-label="{{ __('site.nav.collections') }}">
            <a href="{{ $indexUrl }}" class="{{ $active === 'all' ? 'bg-surface-dark text-surface' : 'text-surface-dark transition-colors duration-200 hover:bg-surface-dark/8 active:bg-surface-dark/14 focus-visible:bg-surface-dark/14 focus-visible:outline-none' }} flex w-full items-center justify-center border-b border-surface-dark px-6 py-5 text-center font-alt text-[14px] font-normal uppercase leading-normal tracking-[0.05em] lg:h-[90px] lg:w-[183px] lg:shrink-0 lg:border-b-0 lg:border-r lg:px-2 lg:py-0">
                {{ __('site.collections.all') }}
            </a>

            @foreach ($collections as $collection)
                @php
                    $url = route('collections.show', ['collection' => $collection]);
                @endphp

                <a href="{{ $url }}" class="{{ $active === $collection->slug ? 'bg-surface-dark text-surface' : 'text-surface-dark transition-colors duration-200 hover:bg-surface-dark/8 active:bg-surface-dark/14 focus-visible:bg-surface-dark/14 focus-visible:outline-none' }} flex w-full items-center justify-center border-b border-surface-dark px-6 py-5 text-center font-alt text-[14px] font-normal uppercase leading-normal tracking-[0.05em] lg:h-[90px] lg:w-[183px] lg:shrink-0 lg:border-b-0 lg:border-r lg:px-2 lg:py-0">
                    {{ str_replace("\n", ' ', $localized($collection->title)) }}
                </a>
            @endforeach
        </nav>
    </div>
</section>
