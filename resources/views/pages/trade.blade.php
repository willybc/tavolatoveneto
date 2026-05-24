<x-layouts.site
    :title="$title"
    :description="$description"
    :canonical="$canonical"
    :alternates="$alternates"
    :x-default="$xDefault"
    :og-image="$ogImage"
    :site-settings="$siteSettings"
    :header-links="$headerLinks"
    :home-footer-links="$homeFooterLinks"
>
    @php
        $locale = app()->getLocale();
        $heroImageUrl = \App\Support\PublicImage::url($tradeHero?->image_path, 'images/trade/1920x1200_trade_architectural-wood-surfaces-florida.webp');
        $tradeStoryParagraphsData = $tradeStoryParagraphs->isNotEmpty()
            ? $tradeStoryParagraphs->map(fn ($item): string => data_get($item->body, $locale) ?: '')
                ->filter()
                ->values()
                ->all()
            : [];
        $tradeSystemItemsData = $tradeSystemItems->isNotEmpty()
            ? $tradeSystemItems->map(fn ($item): array => [
                'number' => $item->display_number,
                'title' => data_get($item->title, $locale) ?: '',
                'body' => data_get($item->body, $locale) ?: '',
                'bullets' => data_get($item->bullets, $locale) ?: [],
            ])
            : collect();
        $tradeOfferItemsData = $tradeOfferItems->isNotEmpty()
            ? $tradeOfferItems->map(fn ($item): array => [
                'title' => data_get($item->title, $locale) ?: '',
                'body' => data_get($item->body, $locale) ?: '',
            ])
            : collect();
        $tradeHowItWorksItemsData = $tradeHowItWorksItems->isNotEmpty()
            ? $tradeHowItWorksItems->map(fn ($item): array => [
                'number' => $item->display_number,
                'title' => data_get($item->title, $locale) ?: '',
                'body' => data_get($item->body, $locale) ?: '',
            ])
            : collect();
        $tradeClosingLinksData = $tradeClosingLinks->isNotEmpty()
            ? $tradeClosingLinks->map(fn ($item): array => [
                'label' => data_get($item->label, $locale) ?: '',
                'url' => $item->url,
            ])
            : collect();
    @endphp

    <section class="relative flex min-h-[calc(100svh-80px)] overflow-hidden bg-surface-dark px-6 pb-16 pt-32 text-surface-tertiary md:px-12 lg:px-[80px] lg:pb-[150px] lg:pt-0">
        <div class="absolute inset-0">
            <picture class="absolute inset-0 size-full">
                @if ($tradeHero?->mobile_image_path)
                    <source media="(max-width: 1023px)" srcset="{{ \App\Support\PublicImage::url($tradeHero->mobile_image_path, '') }}">
                @endif
                <img
                    src="{{ $heroImageUrl }}"
                    alt="{{ __('site.trade.image_alt') }}"
                    class="absolute left-0 top-0 h-full w-full object-cover portada-hero"
                >
            </picture>
        </div>

        <div class="relative z-10 mx-auto flex w-full max-w-[1280px] flex-col justify-end gap-12 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-[830px]">
                <p class="font-alt text-[16px] uppercase leading-none tracking-[0.15em] text-surface-tertiary">
                    {{ data_get($tradeHero?->eyebrow, $locale) }}
                </p>

                <h1 class="mt-5 font-serif text-[56px] font-medium leading-[0.92] text-surface-tertiary sm:text-[74px] lg:text-[85px] lg:leading-[1]">
                    {{ data_get($tradeHero?->headline_line_one, $locale) }}<br>
                    {{ data_get($tradeHero?->headline_line_two, $locale) }}<br>
                    {{ data_get($tradeHero?->headline_line_three, $locale) }}<br>
                    {{ data_get($tradeHero?->headline_line_four, $locale) }}
                </h1>
            </div>

            <div class="max-w-[450px] lg:pb-1">
                <p class="font-alt text-left text-[18px] font-normal leading-[1.6] text-surface-tertiary sm:text-[20px] sm:leading-[1.5] lg:text-right">
                    {{ data_get($tradeHero?->body, $locale) }}
                </p>
            </div>
        </div>
    </section>

    <section class="bg-surface-secondary px-6 py-24 text-surface-dark md:px-12 lg:px-0 lg:py-[150px]">
        <div class="mx-auto grid w-full max-w-[1440px] gap-16 lg:grid-cols-2 lg:gap-0">
            <div class="lg:px-20">
                <div class="max-w-[593px]">
                    <h2 class="font-serif text-[56px] font-medium leading-[0.92] text-surface-dark sm:text-[72px] lg:text-[85px] lg:leading-[0.95]">
                        <span class="block whitespace-nowrap">{{ data_get($tradeStory?->headline_line_one, $locale) }}</span>
                        <span class="block whitespace-nowrap">{{ data_get($tradeStory?->headline_line_two, $locale) }}</span>
                        <span class="block whitespace-nowrap">{{ data_get($tradeStory?->headline_line_three, $locale) }}</span>
                    </h2>
                </div>
            </div>

            <div class="lg:px-20">
                <div class="max-w-[593px] space-y-10 font-alt text-[20px] font-normal leading-[1.9] text-surface-dark">
                    @foreach ($tradeStoryParagraphsData as $paragraph)
                        <p class="whitespace-pre-line">{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="bg-surface px-6 py-24 text-surface-dark md:px-12 lg:px-[65px] lg:py-[150px]">
        <div class="mx-auto flex w-full max-w-[1280px] flex-col gap-20 lg:gap-[80px]">
            <p class="font-alt text-[16px] uppercase leading-none tracking-[0.15em] text-surface-dark">
                {{ data_get($tradeSystem?->eyebrow, $locale) }}
            </p>

            <div class="grid grid-cols-1 gap-12 lg:grid-cols-3 lg:gap-0">
                @foreach ($tradeSystemItemsData as $item)
                    <article class="flex flex-col gap-10 lg:min-h-[592px] lg:px-[60px] {{ ! $loop->first ? 'lg:border-l lg:border-surface-dark/20' : '' }}">
                        <p class="font-serif text-[65px] uppercase leading-none text-surface-dark/30">
                            {{ $item['number'] }}
                        </p>

                        <h2 class="font-serif text-[40px] font-semibold italic leading-[1.12] text-surface-dark">
                            {!! nl2br(e($item['title'])) !!}
                        </h2>

                        <p class="font-alt text-[20px] leading-[1.5] text-surface-dark">
                            {!! nl2br(e($item['body'])) !!}
                        </p>

                        <ul class="space-y-2 font-alt text-[20px] leading-[1.5] text-surface-dark">
                            @foreach ($item['bullets'] as $bullet)
                                <li>{{ '— '.$bullet }}</li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="lg:px-[40px] xl:px-[65px] lg:[background:linear-gradient(to_right,var(--color-surface-dark)_50%,var(--color-surface-secondary)_50%)]">
        <div class="mx-auto w-full max-w-[1280px] lg:grid lg:grid-cols-2">
        <div class="min-w-0 bg-surface-dark px-6 py-24 text-surface-tertiary md:px-12 lg:pl-0 lg:pr-[80px] lg:py-[150px]">
            <div class="flex w-full flex-col gap-20">
                <p class="font-alt text-[16px] uppercase leading-none tracking-[0.15em] text-surface-tertiary">
                    {{ data_get($tradeAccess?->eyebrow, $locale) }}
                </p>

                <h2 class="w-full font-serif text-[56px] font-medium leading-[0.92] text-surface-tertiary sm:text-[72px] xl:text-[85px] xl:leading-[1]">
                    {!! nl2br(e(data_get($tradeAccess?->headline_prefix, $locale))) !!}<span class="italic text-accent-deep">{{ data_get($tradeAccess?->headline_emphasis, $locale) }}</span>{!! nl2br(e(data_get($tradeAccess?->headline_suffix, $locale))) !!}
                </h2>

                <div class="space-y-8 font-alt text-[20px] font-normal leading-[1.6] text-surface-tertiary">
                    @foreach ([data_get($tradeAccess?->paragraph_one, $locale), data_get($tradeAccess?->paragraph_two, $locale)] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="flex min-w-0 flex-col justify-center bg-surface-secondary px-6 py-24 text-surface-dark md:px-12 lg:pl-[80px] lg:pr-0 lg:py-[150px]">
            <div class="flex w-full flex-col gap-20">
                <p class="font-alt text-[16px] uppercase leading-none tracking-[0.15em] text-surface-dark">
                    {{ data_get($tradeAccess?->offer_eyebrow, $locale) }}
                </p>

                <div class="flex flex-col">
                    @foreach ($tradeOfferItemsData as $item)
                        <div class="border-t border-surface-dark/20 py-10 lg:py-[50px]">
                            <p class="font-alt text-[20px] font-normal uppercase leading-[1.3] text-accent-deep">
                                {{ '— '.$item['title'] }}
                            </p>

                            <p class="mt-5 font-alt text-[20px] font-normal leading-[1.6] text-surface-dark">
                                {{ $item['body'] }}
                            </p>
                        </div>
                    @endforeach
                    <div class="border-t border-surface-dark/20"></div>
                </div>
            </div>
        </div>
        </div>
    </section>

    <section class="bg-surface-tertiary px-6 py-24 text-surface-dark md:px-12 lg:px-[65px] lg:py-[150px]">
        <div class="mx-auto flex w-full max-w-[1280px] flex-col gap-20 lg:gap-[80px]">
            <p class="font-alt text-[16px] uppercase leading-none tracking-[0.15em] text-surface-dark">
                {{ data_get($tradeHowItWorks?->eyebrow, $locale) }}
            </p>

            <div class="grid grid-cols-1 gap-12 lg:grid-cols-4 lg:gap-0">
                @foreach ($tradeHowItWorksItemsData as $item)
                    <article class="flex flex-col gap-10 lg:min-h-[350px] lg:px-10 {{ ! $loop->first ? 'lg:border-l lg:border-surface-dark/20' : '' }}">
                        <p class="font-serif text-[65px] uppercase leading-none text-surface-dark/30">
                            {{ $item['number'] }}
                        </p>

                        <h2 class="font-serif text-[40px] font-semibold italic leading-[1.12] text-surface-dark">
                            {!! nl2br(e($item['title'])) !!}
                        </h2>

                        <p class="font-alt text-[20px] leading-[1.5] text-surface-dark">
                            {!! nl2br(e($item['body'])) !!}
                        </p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-surface px-6 py-24 text-surface-dark md:px-12 lg:px-[65px] lg:py-[150px]">
        <div class="mx-auto flex w-full max-w-[1280px] flex-col gap-10 lg:gap-5">
            <p class="font-alt text-[16px] uppercase leading-none tracking-[0.15em] text-surface-dark">
                {{ data_get($tradeClosing?->eyebrow, $locale) }}
            </p>

            <div class="flex flex-col gap-12 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-[720px]">
                    <h2 class="font-serif text-[56px] font-medium leading-[0.92] text-surface-dark sm:text-[72px] lg:text-[85px] lg:leading-[1]">
                        {{ data_get($tradeClosing?->headline_line_one, $locale) }}<br>
                        {{ data_get($tradeClosing?->headline_line_two, $locale) }}<br>
                        {{ data_get($tradeClosing?->headline_prefix, $locale) }}
                        <span class="italic text-accent-deep">{{ data_get($tradeClosing?->headline_emphasis, $locale) }}</span>.
                    </h2>
                </div>

                <div class="flex w-full max-w-[546px] flex-col gap-10 lg:items-end">
                    @foreach ($tradeClosingLinksData as $link)
                        <a
                            href="{{ $link['url'] }}"
                            class="font-alt text-[16px] uppercase leading-none tracking-[0.15em] underline underline-offset-4 transition-colors hover:text-accent-deep {{ $loop->first ? 'text-accent-deep decoration-accent-deep/60' : 'text-surface-dark decoration-surface-dark/60' }}"
                        >
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</x-layouts.site>
