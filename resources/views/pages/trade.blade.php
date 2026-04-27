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
        $heroImageUrl = \App\Support\PublicImage::url($tradeHero?->image_path, 'images/trade/hero.png');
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
            <img
                src="{{ $heroImageUrl }}"
                alt="{{ __('site.trade.image_alt') }}"
                class="absolute left-0 top-0 h-full w-full object-cover object-center"
            >
            <div
                class="absolute inset-0"
                style="background-image: linear-gradient(90deg, rgba(154, 125, 80, 0.2) 0%, rgba(154, 125, 80, 0.2) 100%), linear-gradient(90deg, rgba(0, 0, 0, 0.2) 0%, rgba(0, 0, 0, 0.2) 100%);"
            ></div>
        </div>

        <div class="relative z-10 mx-auto flex w-full max-w-[1440px] flex-col justify-end gap-16 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-[830px]">
                <p class="font-alt text-[16px] uppercase leading-none tracking-[0.15em] text-surface-tertiary">
                    {{ data_get($tradeHero?->eyebrow, $locale) }}
                </p>

                <h1 class="mt-5 font-serif text-[56px] font-medium leading-[0.92] text-surface-tertiary sm:text-[74px] lg:text-[100px] lg:leading-[1]">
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

    <section class="bg-surface-secondary px-6 py-20 text-surface-dark md:px-12 lg:px-0 lg:py-[150px]">
        <div class="mx-auto grid w-full max-w-[1440px] gap-16 lg:grid-cols-2 lg:gap-0">
            <div class="lg:px-20">
                <div class="max-w-[593px]">
                    <h2 class="font-serif text-[56px] font-medium leading-[0.92] text-surface-dark sm:text-[72px] lg:text-[95px] lg:leading-[0.95]">
                        <span class="block whitespace-nowrap">{{ data_get($tradeStory?->headline_line_one, $locale) }}</span>
                        <span class="block whitespace-nowrap">{{ data_get($tradeStory?->headline_line_two, $locale) }}</span>
                        <span class="block whitespace-nowrap">{{ data_get($tradeStory?->headline_line_three, $locale) }}</span>
                    </h2>
                </div>
            </div>

            <div class="lg:px-20">
                <div class="max-w-[593px] space-y-10 font-alt text-[22px] font-normal leading-[1.9] text-surface-dark sm:text-[24px] sm:leading-[2] lg:text-[25px] lg:leading-[2]">
                    @foreach ($tradeStoryParagraphsData as $paragraph)
                        <p class="whitespace-pre-line">{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="bg-surface px-6 pt-20 text-surface-dark md:px-12 lg:px-[65px] lg:pt-[150px]">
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

            <div class="h-px w-[calc(100%+3rem)] bg-surface-dark/20 md:w-[calc(100%+6rem)] lg:w-[calc(100%+130px)]"></div>
        </div>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-2">
        <div class="bg-surface-dark px-6 py-20 text-surface-tertiary md:px-12 lg:px-20 lg:py-[150px]">
            <div class="mx-auto flex w-full max-w-[560px] flex-col gap-20 lg:mx-0">
                <p class="font-alt text-[16px] uppercase leading-none tracking-[0.15em] text-surface-tertiary">
                    {{ data_get($tradeAccess?->eyebrow, $locale) }}
                </p>

                <div class="max-w-[637px]">
                    <h2 class="font-serif text-[56px] font-medium leading-[0.92] text-surface-tertiary sm:text-[72px] lg:text-[100px] lg:leading-[1]">
                        {{ data_get($tradeAccess?->headline_prefix, $locale) }}
                        <span class="italic text-accent-deep">{{ data_get($tradeAccess?->headline_emphasis, $locale) }}</span>{{ data_get($tradeAccess?->headline_suffix, $locale) }}
                    </h2>
                </div>

                <div class="max-w-[560px] space-y-8 font-alt text-[22px] font-normal leading-[1.6] text-surface-tertiary sm:text-[24px] lg:text-[25px] lg:leading-[1.4]">
                    @foreach ([data_get($tradeAccess?->paragraph_one, $locale), data_get($tradeAccess?->paragraph_two, $locale)] as $paragraph)
                        <p class="whitespace-pre-line">{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="bg-surface-secondary px-6 py-20 text-surface-dark md:px-12 lg:px-20 lg:py-[150px]">
            <div class="mx-auto flex w-full max-w-[560px] flex-col gap-20 lg:mx-0">
                <p class="font-alt text-[16px] uppercase leading-none tracking-[0.15em] text-surface-dark">
                    {{ data_get($tradeAccess?->offer_eyebrow, $locale) }}
                </p>

                <div class="flex flex-col">
                    @foreach ($tradeOfferItemsData as $item)
                        <div class="border-t border-surface-dark/20 py-10 first:pt-10 last:border-b">
                            <p class="font-alt text-[22px] uppercase leading-[1.3] text-accent-deep sm:text-[24px] lg:text-[25px]">
                                {{ '— '.$item['title'] }}
                            </p>

                            <p class="mt-5 font-alt text-[22px] leading-[1.6] text-surface-dark sm:text-[24px] lg:text-[25px] lg:leading-[2]">
                                {{ $item['body'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="bg-surface-tertiary px-6 py-20 text-surface-dark md:px-12 lg:px-[65px] lg:py-[150px]">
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

    <section class="bg-surface px-6 py-20 text-surface-dark md:px-12 lg:px-[65px] lg:py-[150px]">
        <div class="mx-auto flex w-full max-w-[1280px] flex-col gap-10 lg:gap-5">
            <p class="font-alt text-[16px] uppercase leading-none tracking-[0.15em] text-surface-dark">
                {{ data_get($tradeClosing?->eyebrow, $locale) }}
            </p>

            <div class="flex flex-col gap-12 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-[720px]">
                    <h2 class="font-serif text-[56px] font-medium leading-[0.92] text-surface-dark sm:text-[72px] lg:text-[100px] lg:leading-[1]">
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
