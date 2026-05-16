@props([
    'siteSettings' => null,
    'headerLinks' => collect(),
])

@php
    $locale = app()->getLocale();
    $defaultLocale = config('app.locale');
    $homeUrl = $locale === $defaultLocale
        ? route('home')
        : route('localized.home', ['locale' => $locale]);
    $collectionsUrl = $locale === $defaultLocale
        ? route('collections')
        : route('localized.collections', ['locale' => $locale]);
    $aboutUrl = $locale === $defaultLocale
        ? route('about')
        : route('localized.about', ['locale' => $locale]);
    $tradeUrl = $locale === $defaultLocale
        ? route('trade')
        : route('localized.trade', ['locale' => $locale]);
    $contactUrl = $locale === $defaultLocale
        ? route('contact')
        : route('localized.contact', ['locale' => $locale]);
    $requestSamplesUrl = $locale === $defaultLocale
        ? route('request-samples')
        : route('localized.request-samples', ['locale' => $locale]);
    $resolveLinkUrl = function (?string $url) use ($aboutUrl, $collectionsUrl, $tradeUrl, $contactUrl, $homeUrl): string {
        if (! is_string($url) || $url === '') {
            return '#';
        }

        if ($url === '#collections') {
            return $collectionsUrl;
        }

        if ($url === '#about-us') {
            return $aboutUrl;
        }

        if ($url === '#trade') {
            return $tradeUrl;
        }

        if ($url === '#contact') {
            return $contactUrl;
        }

        if (str_starts_with($url, '#') && request()->routeIs('about', 'localized.about', 'trade', 'localized.trade', 'contact', 'localized.contact')) {
            return "{$homeUrl}{$url}";
        }

        return $url;
    };
    $fallbackLinks = collect([
        'left' => collect([
            ['label' => [$locale => __('site.nav.collections')], 'url' => '#collections'],
            ['label' => [$locale => __('site.nav.about_us')], 'url' => '#about-us'],
        ]),
        'right' => collect([
            ['label' => [$locale => __('site.nav.trade')], 'url' => '#trade'],
            ['label' => [$locale => __('site.nav.contact')], 'url' => '#contact'],
        ]),
    ]);
    $leftLinks = $headerLinks->get('left', collect())->isNotEmpty()
        ? $headerLinks->get('left')
        : $fallbackLinks->get('left');
    $rightLinks = $headerLinks->get('right', collect())->isNotEmpty()
        ? $headerLinks->get('right')
        : $fallbackLinks->get('right');
    $allLinks = $leftLinks->merge($rightLinks);
    $logoUrl = \App\Support\PublicImage::url($siteSettings?->logo_path, 'images/logo.svg');
@endphp

<header
    class="relative z-40 h-20 w-full bg-surface-dark text-surface-tertiary"
    x-data="{ open: false }"
    x-on:toggle-mobile-menu.window="open = !open"
>
    <nav class="mx-auto flex h-full w-full max-w-[1440px] items-center justify-between px-6 font-alt text-base font-normal uppercase leading-none tracking-[0.15em] md:px-12 lg:px-[100px]">
        <div class="hidden items-center gap-[30px] lg:flex">
            @foreach ($leftLinks as $link)
                <a href="{{ $resolveLinkUrl(data_get($link, 'url')) }}" class="transition-colors hover:text-accent-soft">{{ data_get($link, "label.{$locale}") }}</a>
            @endforeach
        </div>

        <a href="{{ route('home') }}" aria-label="{{ __('site.nav.home') }}" class="absolute left-1/2 top-1/2 flex h-20 w-[220px] -translate-x-1/2 -translate-y-1/2 items-center justify-center">
            <img src="{{ $logoUrl }}" alt="Tavolato Veneto" class="h-[52px] w-auto" />
        </a>

        <div class="ml-auto hidden items-center gap-[30px] lg:flex">
            @foreach ($rightLinks as $link)
                <a href="{{ $resolveLinkUrl(data_get($link, 'url')) }}" class="transition-colors hover:text-accent-soft">{{ data_get($link, "label.{$locale}") }}</a>
            @endforeach
            <div class="relative" x-data="{ langOpen: false }" @click.outside="langOpen = false" aria-label="{{ __('site.nav.language') }}">
                <button
                    type="button"
                    @click="langOpen = !langOpen"
                    class="flex cursor-pointer items-center gap-2 text-sm font-bold tracking-[0.15em] transition-colors hover:text-accent-soft"
                >
                    <span>{{ strtoupper(app()->getLocale()) }}</span>
                    <svg class="h-4 w-4 transition-transform duration-200" :class="langOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
                <div
                    x-show="langOpen"
                    x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 -translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-100"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-1"
                    class="absolute right-0 top-full mt-3 flex min-w-[56px] flex-col bg-surface-dark py-2 font-alt text-sm font-bold tracking-[0.15em]"
                    style="display: none;"
                >
                    @if(app()->getLocale() !== 'en')
                        <a href="{{ route('home') }}" class="px-4 py-2 uppercase transition-colors hover:text-accent-soft">EN</a>
                    @endif
                    @if(app()->getLocale() !== 'it')
                        <a href="{{ route('localized.home', ['locale' => 'it']) }}" class="px-4 py-2 uppercase transition-colors hover:text-accent-soft">IT</a>
                    @endif
                    @if(app()->getLocale() !== 'ru')
                        <a href="{{ route('localized.home', ['locale' => 'ru']) }}" class="px-4 py-2 uppercase transition-colors hover:text-accent-soft">RU</a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Burger button — mobile only --}}
        <button
            type="button"
            onclick="window.dispatchEvent(new CustomEvent('toggle-mobile-menu'))"
            class="relative ml-auto flex size-10 cursor-pointer items-center justify-center lg:hidden"
            :aria-expanded="open"
            aria-label="{{ __('site.nav.open_menu') }}"
        >
            <span class="flex w-6 flex-col gap-[6px]">
                <span
                    class="block h-px w-full origin-center bg-current transition-all duration-300"
                    :class="open ? 'translate-y-[7px] rotate-45' : ''"
                ></span>
                <span
                    class="block h-px w-full origin-center bg-current transition-all duration-300"
                    :class="open ? 'opacity-0' : ''"
                ></span>
                <span
                    class="block h-px w-full origin-center bg-current transition-all duration-300"
                    :class="open ? '-translate-y-[7px] -rotate-45' : ''"
                ></span>
            </span>
        </button>
    </nav>

    {{-- Mobile fullscreen menu overlay --}}
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-x-8"
        x-transition:enter-end="opacity-100 translate-x-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-x-0"
        x-transition:leave-end="opacity-0 -translate-x-8"
        class="fixed inset-0 z-50 flex flex-col overflow-y-auto bg-surface-dark lg:hidden"
        style="display: none;"
    >
        {{-- Top bar: logo + close --}}
        <div class="flex h-20 shrink-0 items-center justify-between px-6 md:px-12">
            <a href="{{ $homeUrl }}" onclick="window.dispatchEvent(new CustomEvent('toggle-mobile-menu'))">
                <img src="{{ $logoUrl }}" alt="Tavolato Veneto" class="h-[52px] w-auto" />
            </a>
            <button
                type="button"
                onclick="window.dispatchEvent(new CustomEvent('toggle-mobile-menu'))"
                class="flex size-10 cursor-pointer items-center justify-center text-surface-tertiary transition-colors hover:text-accent-soft"
                aria-label="{{ __('site.nav.close_menu') }}"
            >
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Nav links --}}
        <nav class="flex flex-1 flex-col px-6 pt-6 md:px-12">
            @foreach ($allLinks as $link)
                <a
                    href="{{ $resolveLinkUrl(data_get($link, 'url')) }}"
                    onclick="window.dispatchEvent(new CustomEvent('toggle-mobile-menu'))"
                    class="border-b border-surface-tertiary/10 py-7 font-serif text-[40px] font-medium leading-none text-surface-tertiary transition-colors hover:text-accent-soft sm:text-[52px]"
                >
                    {{ data_get($link, "label.{$locale}") }}
                </a>
            @endforeach

            {{-- Language switcher — right after Contact --}}
            <div class="flex border-b border-surface-tertiary/10 font-alt text-base font-bold uppercase tracking-[0.15em]" aria-label="{{ __('site.nav.language') }}">
                <a
                    href="{{ route('home') }}"
                    onclick="window.dispatchEvent(new CustomEvent('toggle-mobile-menu'))"
                    class="flex flex-1 items-center justify-center py-7 transition-colors {{ app()->getLocale() === 'en' ? 'text-accent-soft' : 'text-surface-tertiary/40 hover:text-surface-tertiary' }}"
                >EN</a>
                <span class="flex items-center text-surface-tertiary/20" aria-hidden="true">/</span>
                <a
                    href="{{ route('localized.home', ['locale' => 'it']) }}"
                    onclick="window.dispatchEvent(new CustomEvent('toggle-mobile-menu'))"
                    class="flex flex-1 items-center justify-center py-7 transition-colors {{ app()->getLocale() === 'it' ? 'text-accent-soft' : 'text-surface-tertiary/40 hover:text-surface-tertiary' }}"
                >IT</a>
                <span class="flex items-center text-surface-tertiary/20" aria-hidden="true">/</span>
                <a
                    href="{{ route('localized.home', ['locale' => 'ru']) }}"
                    onclick="window.dispatchEvent(new CustomEvent('toggle-mobile-menu'))"
                    class="flex flex-1 items-center justify-center py-7 transition-colors {{ app()->getLocale() === 'ru' ? 'text-accent-soft' : 'text-surface-tertiary/40 hover:text-surface-tertiary' }}"
                >RU</a>
            </div>
        </nav>
    </div>
</header>
