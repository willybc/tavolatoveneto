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
        $heroImageUrl = \App\Support\PublicImage::url($aboutHero?->image_path, 'images/about/1920x1200_about_us_italian-crafted-european-oak-flooring.webp');
        $storyParagraphs = $aboutStoryParagraphs->isNotEmpty()
            ? $aboutStoryParagraphs->map(fn ($item): string => data_get($item->body, $locale) ?: '')
                ->filter()
                ->values()
                ->all()
            : [];
        $systemItems = $aboutSystemItems->isNotEmpty()
            ? $aboutSystemItems->map(fn ($item): array => [
                'number' => $item->display_number,
                'title' => data_get($item->title, $locale) ?: '',
                'body' => data_get($item->body, $locale) ?: '',
                'bullets' => data_get($item->bullets, $locale) ?: [],
            ])
            : collect();
        $processItems = $aboutProcessItems->isNotEmpty()
            ? $aboutProcessItems->map(fn ($item): array => [
                'number' => $item->display_number,
                'title' => data_get($item->title, $locale) ?: '',
                'body' => data_get($item->body, $locale) ?: '',
            ])
            : collect();
        $certificationItems = $aboutCertificationItems->isNotEmpty()
            ? $aboutCertificationItems->map(fn ($item): array => [
                'title' => data_get($item->title, $locale) ?: '',
                'body' => data_get($item->body, $locale) ?: '',
            ])
            : collect();
    @endphp

    <section class="relative flex min-h-[calc(100svh-80px)] overflow-hidden bg-surface-dark px-6 pb-16 pt-32 text-surface-tertiary md:px-12 lg:px-[80px] lg:pb-[150px] lg:pt-0">
        <div class="absolute inset-0">
            <picture class="absolute inset-0 size-full">
                @if ($aboutHero?->mobile_image_path)
                    <source media="(max-width: 1023px)" srcset="{{ \App\Support\PublicImage::url($aboutHero->mobile_image_path, '') }}">
                @endif
                <img
                    src="{{ $heroImageUrl }}"
                    alt="{{ __('site.about.image_alt') }}"
                    class="absolute left-0 top-0 h-full w-full object-cover portada-hero"
                >
            </picture>
        </div>

        <div class="relative z-10 mx-auto flex w-full max-w-[1280px] flex-col justify-end gap-12 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-[620px]">
                <h1 class="font-serif text-[56px] font-medium leading-[0.92] text-surface-tertiary sm:text-[74px] lg:text-[85px] lg:leading-[1]">
                    {{ data_get($aboutHero?->headline_line_one, $locale) }}<br>
                    {{ data_get($aboutHero?->headline_line_two, $locale) }}<br>
                    {{ data_get($aboutHero?->headline_line_three, $locale) }}
                </h1>
            </div>

            <div class="max-w-[450px] lg:pb-1">
                <p class="font-alt text-left text-[18px] font-normal leading-[1.6] text-surface-tertiary sm:text-[20px] sm:leading-[1.5] lg:text-right">
                    {!! nl2br(e(data_get($aboutHero?->body, $locale))) !!}
                </p>
            </div>
        </div>
    </section>

    <section class="bg-surface-secondary px-6 py-24 text-surface-dark md:px-12 lg:px-0 lg:py-[150px]">
        <div class="mx-auto grid w-full max-w-[1440px] gap-16 lg:grid-cols-2 lg:gap-0">
            <div class="lg:px-20">
                <div class="max-w-[560px]">
                    <p class="font-alt text-[16px] uppercase leading-none tracking-[0.15em] text-surface-dark">
                        {{ data_get($aboutStory?->eyebrow, $locale) }}
                    </p>

                    <h2 class="mt-[50px] font-serif text-[56px] font-medium leading-[0.92] text-surface-dark sm:text-[72px] lg:text-[85px] lg:leading-[0.95]">
                        {{ data_get($aboutStory?->headline_line_one, $locale) }}<br>
                        {{ data_get($aboutStory?->headline_line_two, $locale) }}<br>
                        {{ data_get($aboutStory?->headline_line_three, $locale) }}<br>
                        {{ data_get($aboutStory?->headline_line_four, $locale) }}
                    </h2>
                </div>
            </div>

            <div class="lg:px-20">
                <div class="max-w-[560px] space-y-10 font-alt text-[20px] font-normal leading-[1.9] text-surface-dark">
                    @foreach ($storyParagraphs as $paragraph)
                        <p class="whitespace-pre-line">{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="bg-surface-dark px-6 pt-24 text-surface-tertiary md:px-12 lg:px-[100px] lg:pt-[200px]">
        <div class="mx-auto flex w-full max-w-[1440px] flex-col items-center">
            <blockquote class="max-w-[1241px] text-center font-serif text-[42px] font-medium italic leading-[1.08] text-surface-tertiary sm:text-[56px] lg:text-[80px] lg:leading-[1]">
                {{ data_get($aboutQuote?->start_text, $locale) }}
                <span class="text-accent-deep">{{ data_get($aboutQuote?->highlight_text, $locale) }}</span>{{ data_get($aboutQuote?->end_text, $locale) }}
            </blockquote>

            <div class="mt-20 h-px w-[calc(100%+3rem)] bg-accent-deep/70 md:w-[calc(100%+6rem)] lg:mt-[200px] lg:w-[calc(100%+200px)]"></div>
        </div>
    </section>

    <section class="bg-surface px-6 py-24 text-surface-dark md:px-12 lg:px-[65px] lg:py-[150px]">
        <div class="mx-auto flex w-full max-w-[1280px] flex-col gap-20 lg:gap-[80px]">
            <p class="font-alt text-[16px] uppercase leading-none tracking-[0.15em] text-surface-dark">
                {{ data_get($aboutSystem?->eyebrow, $locale) }}
            </p>

            <div class="grid grid-cols-1 gap-12 lg:grid-cols-3 lg:gap-0">
                @foreach ($systemItems as $item)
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

    <section class="bg-surface-tertiary px-6 py-24 text-surface-dark md:px-12 lg:px-[65px] lg:py-[150px]">
        <div class="mx-auto flex w-full max-w-[1280px] flex-col gap-20 lg:gap-[80px]">
            <p class="font-alt text-[16px] uppercase leading-none tracking-[0.15em] text-surface-dark">
                {{ data_get($aboutProcess?->eyebrow, $locale) }}
            </p>

            <div class="grid grid-cols-1 gap-12 lg:grid-cols-4 lg:gap-0">
                @foreach ($processItems as $item)
                    <article class="flex flex-col gap-10 lg:min-h-[470px] lg:px-10 {{ ! $loop->first ? 'lg:border-l lg:border-surface-dark/20' : '' }}">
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

    <section class="bg-surface-secondary px-6 py-24 text-surface-dark md:px-12 lg:px-[65px] lg:py-[150px]">
        <div class="mx-auto flex w-full max-w-[1280px] flex-col gap-20 lg:gap-[80px]">
            <p class="font-alt text-[16px] uppercase leading-none tracking-[0.15em] text-surface-dark">
                {{ data_get($aboutCertification?->eyebrow, $locale) }}
            </p>

            <div class="grid grid-cols-1 gap-12 lg:grid-cols-4 lg:gap-0">
                @foreach ($certificationItems as $item)
                    <article class="flex flex-col gap-10 lg:min-h-[162px] lg:px-[32px] {{ ! $loop->first ? 'lg:border-l lg:border-surface-dark/20' : '' }}">
                        <h2 class="font-serif text-[40px] font-semibold italic leading-[1.12] text-surface-dark">
                            {{ $item['title'] }}
                        </h2>

                        <p class="font-alt text-[20px] leading-[1.5] text-surface-dark">
                            {{ $item['body'] }}
                        </p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.site>
