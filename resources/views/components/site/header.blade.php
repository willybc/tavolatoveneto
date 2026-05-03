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
    $logoUrl = \App\Support\PublicImage::url($siteSettings?->logo_path, 'images/logo.svg');
@endphp

<header class="relative h-20 w-full bg-surface-dark text-surface-tertiary">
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
            <div class="flex items-center gap-2 text-sm font-bold tracking-[0.15em]" aria-label="{{ __('site.nav.language') }}">
                <a href="{{ route('home') }}" class="transition-colors hover:text-accent-soft {{ app()->getLocale() === 'en' ? 'text-accent-soft' : '' }}">EN</a>
                <span class="text-surface-tertiary/50">/</span>
                <a href="{{ route('localized.home', ['locale' => 'it']) }}" class="transition-colors hover:text-accent-soft {{ app()->getLocale() === 'it' ? 'text-accent-soft' : '' }}">IT</a>
                <span class="text-surface-tertiary/50">/</span>
                <a href="{{ route('localized.home', ['locale' => 'ru']) }}" class="transition-colors hover:text-accent-soft {{ app()->getLocale() === 'ru' ? 'text-accent-soft' : '' }}">RU</a>
            </div>
        </div>

        <button type="button" class="ml-auto flex size-10 items-center justify-center lg:hidden" aria-label="{{ __('site.nav.open_menu') }}">
            <span class="flex w-6 flex-col gap-1.5">
                <span class="h-px w-full bg-current"></span>
                <span class="h-px w-full bg-current"></span>
            </span>
        </button>
    </nav>
</header>
