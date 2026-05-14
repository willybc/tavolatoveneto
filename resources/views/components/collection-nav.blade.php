@props([
    'collections',
    'active' => null,
])

@php
    $locale = app()->getLocale();
    $defaultLocale = config('app.locale');
    $fallbackLocale = config('app.fallback_locale');
    $localized = fn ($value): string => data_get($value, $locale) ?: data_get($value, $fallbackLocale) ?: '';
    $indexUrl = $locale === $defaultLocale
        ? route('collections')
        : route('localized.collections', ['locale' => $locale]);
@endphp

<section class="bg-surface text-surface-dark">
    <div class="mx-auto flex w-full max-w-[1440px] justify-center overflow-x-auto">
        <nav class="flex h-[90px] w-max min-w-[1280px] items-start justify-center border-l border-surface-dark" aria-label="{{ __('site.nav.collections') }}">
            <a href="{{ $indexUrl }}" class="{{ $active === 'all' ? 'bg-surface-dark text-surface' : 'text-surface-dark' }} flex h-[90px] w-[183px] shrink-0 items-center justify-center border-r border-surface-dark px-2 text-center font-alt text-[14px] font-normal uppercase leading-normal tracking-[0.05em]">
                {{ __('site.collections.all') }}
            </a>

            @foreach ($collections as $collection)
                @php
                    $url = $locale === $defaultLocale
                        ? route('collections.show', ['collection' => $collection])
                        : route('localized.collections.show', ['locale' => $locale, 'collection' => $collection]);
                @endphp

                <a href="{{ $url }}" class="{{ $active === $collection->slug ? 'bg-surface-dark text-surface' : 'text-surface-dark' }} flex h-[90px] w-[183px] shrink-0 items-center justify-center border-r border-surface-dark px-2 text-center font-alt text-[14px] font-normal uppercase leading-normal tracking-[0.05em]">
                    {{ str_replace("\n", ' ', $localized($collection->title)) }}
                </a>
            @endforeach
        </nav>
    </div>
</section>
