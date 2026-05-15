@props([
    'siteSettings' => null,
    'homeFooterLinks' => collect(),
    'footerCollections' => collect(),
    'locale' => 'en',
])

@php
    $contactPhone = $siteSettings?->contact_phone ?: __('site.footer.contact.phone');
    $contactEmail = $siteSettings?->contact_email ?: __('site.footer.contact.email');
    $contactPhoneHref = preg_replace('/[^+0-9]/', '', $contactPhone);
    $copyright = data_get($siteSettings?->copyright, $locale) ?: __('site.footer.copyright');
    $defaultLocale = config('app.locale');
    $homeUrl = $locale === $defaultLocale
        ? route('home')
        : route('localized.home', ['locale' => $locale]);
    $resolveLinkUrl = function (?string $url) use ($homeUrl): string {
        if (! is_string($url) || $url === '') {
            return '#';
        }

        if (str_starts_with($url, '#') && ! request()->routeIs('home', 'localized.home')) {
            return "{$homeUrl}{$url}";
        }

        return $url;
    };

    $fallbackLinks = fn (string $section, string $url = '#'): \Illuminate\Support\Collection => collect(__('site.footer.'.$section.'.items'))
        ->map(fn (string $label): array => [
            'label' => [$locale => $label],
            'url' => $url,
        ]);

    $localizedValue = fn (mixed $value): ?string => data_get($value, $locale)
        ?: data_get($value, $defaultLocale)
        ?: (is_string($value) ? $value : null);
    $collectionRoute = fn ($collection): string => $locale === $defaultLocale
        ? route('collections.show', ['collection' => $collection])
        : route('localized.collections.show', ['locale' => $locale, 'collection' => $collection]);
    $footerCollectionLinks = collect($footerCollections)
        ->take(6)
        ->map(fn ($collection): array => [
            'label' => [$locale => str_replace("\n", ' ', $localizedValue($collection->title) ?: $collection->slug)],
            'url' => $collectionRoute($collection),
        ]);

    $collectionsLinks = $footerCollectionLinks->isNotEmpty()
        ? $footerCollectionLinks
        : ($homeFooterLinks->get('collections', collect())->isNotEmpty()
        ? $homeFooterLinks->get('collections')->take(6)
        : $fallbackLinks('collections', route('collections'))->take(6));
    $applicationsLinks = $homeFooterLinks->get('applications', collect())->isNotEmpty()
        ? $homeFooterLinks->get('applications')
        : $fallbackLinks('applications', '#applications');
    $tradeLinks = $homeFooterLinks->get('trade', collect())->isNotEmpty()
        ? $homeFooterLinks->get('trade')
        : $fallbackLinks('trade', '#trade');
    $legalLinks = $homeFooterLinks->get('legal', collect())->isNotEmpty()
        ? $homeFooterLinks->get('legal')
        : $fallbackLinks('legal');
@endphp

<footer id="contact" class="bg-surface-dark px-6 py-20 text-surface-tertiary sm:px-10 lg:px-12 lg:py-[100px]">
    <div class="grid gap-16 lg:grid-cols-2 lg:gap-6">
        <div class="flex min-w-0 flex-col justify-between gap-20 lg:gap-40">
            <div class="flex flex-col gap-8">
                <p class="font-alt text-[12px] font-medium uppercase leading-[1.4] tracking-[0.15em]">
                    {{ __('site.footer.collections.heading') }}
                </p>

                <nav class="flex max-w-[690px] flex-wrap items-center gap-x-3 gap-y-3 font-alt text-[25px] font-normal leading-[1.2] tracking-[-0.01em]" aria-label="{{ __('site.footer.collections.heading') }}">
                    @foreach ($collectionsLinks as $link)
                        <a href="{{ $resolveLinkUrl(data_get($link, 'url')) }}" class="group relative pb-3">
                            <span class="relative z-10">{{ data_get($link, "label.{$locale}") }}</span>
                            <span class="absolute bottom-0 left-0 h-3 w-full bg-accent-soft/40 opacity-0 transition-opacity duration-200 group-hover:opacity-100" aria-hidden="true"></span>
                        </a>

                        @unless ($loop->last)
                            <span class="text-accent-soft/70" aria-hidden="true">/</span>
                        @endunless
                    @endforeach
                </nav>
            </div>

            <nav class="flex flex-wrap gap-x-6 gap-y-3 font-alt text-[12px] font-medium uppercase leading-[1.4] tracking-[0.15em]" aria-label="{{ __('site.footer.legal.heading') }}">
                @foreach ($legalLinks as $link)
                    <a href="{{ $resolveLinkUrl(data_get($link, 'url')) }}" class="transition-colors duration-200 hover:text-white">{{ data_get($link, "label.{$locale}") }}</a>
                @endforeach
            </nav>
        </div>

        <div class="flex min-w-0 flex-col justify-between gap-20">
            <div class="grid gap-12 sm:grid-cols-3 sm:items-start">
                <div class="flex flex-col gap-8 uppercase">
                    <p class="font-alt text-[12px] font-medium leading-[1.4] tracking-[0.15em]">
                        {{ __('site.footer.contact.heading') }}
                    </p>

                    <div class="flex flex-col gap-1 font-alt text-[16px] font-normal leading-normal tracking-[0.15em]">
                        <a href="tel:{{ $contactPhoneHref }}" class="text-accent-deep">{{ $contactPhone }}</a>
                        <a href="mailto:{{ $contactEmail }}" class="transition-colors duration-200 hover:text-white">{{ $contactEmail }}</a>
                    </div>
                </div>

                <div class="flex flex-col gap-8 sm:items-end sm:text-right">
                    <p class="font-alt text-[12px] font-medium uppercase leading-[1.4] tracking-[0.15em]">
                        {{ __('site.footer.applications.heading') }}
                    </p>

                    <nav class="flex flex-col gap-5 font-alt text-[14px] font-normal leading-[1.4]" aria-label="{{ __('site.footer.applications.heading') }}">
                        @foreach ($applicationsLinks as $link)
                            <a href="{{ $resolveLinkUrl(data_get($link, 'url')) }}" class="transition-colors duration-200 hover:text-white">{{ data_get($link, "label.{$locale}") }}</a>
                        @endforeach
                    </nav>
                </div>

                <div class="flex flex-col gap-8 sm:items-end sm:text-right">
                    <p class="font-alt text-[12px] font-medium uppercase leading-[1.4] tracking-[0.15em]">
                        {{ __('site.footer.trade.heading') }}
                    </p>

                    <nav class="flex flex-col gap-5 font-alt text-[14px] font-normal leading-[1.4]" aria-label="{{ __('site.footer.trade.heading') }}">
                        @foreach ($tradeLinks as $link)
                            <a href="{{ $resolveLinkUrl(data_get($link, 'url')) }}" class="transition-colors duration-200 hover:text-white">{{ data_get($link, "label.{$locale}") }}</a>
                        @endforeach
                    </nav>
                </div>
            </div>

            <div class="flex items-end justify-between gap-6">
                <p class="font-alt text-[12px] font-medium uppercase leading-[1.4] tracking-[0.15em]">
                    {{ $copyright }}
                </p>

                <a href="#" class="flex size-8 items-center justify-center text-[24px] leading-none text-accent-soft" aria-label="{{ __('site.footer.back_to_top') }}">
                    &uarr;
                </a>
            </div>
        </div>
    </div>
</footer>
