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
        $fallbackLocale = config('app.fallback_locale');
        $localized = fn ($value): string => data_get($value, $locale) ?: data_get($value, $fallbackLocale) ?: '';
        $heroImageUrl = \App\Support\PublicImage::url($collection->hero_image_path, $collection->image_path);
        $heroImageAlt = $localized($collection->hero_image_alt) ?: str_replace("\n", ' ', $localized($collection->title));
        $galleryImages = $collection->galleryItems->values();
        $faqItems = $collection->faqItems
            ->map(fn ($item): array => [
                'question' => $localized($item->question),
                'answer' => $localized($item->answer),
            ])
            ->filter(fn (array $item): bool => $item['question'] !== '' && $item['answer'] !== '')
            ->values();
        $inverted = $collection->detail_inverted;
        $leftPanelClass = $inverted ? 'bg-surface-secondary text-surface-dark' : 'bg-surface-dark text-surface-tertiary';
        $rightPanelClass = $inverted ? 'bg-surface-dark text-surface-tertiary' : 'bg-surface-secondary text-surface-dark';
        $headlineTextClass = $inverted ? 'text-surface-dark' : 'text-surface-tertiary';
        $specBorderClass = $inverted ? 'border-surface-tertiary/20' : 'border-surface-dark/20';
        $specValueClass = $inverted ? 'text-surface-tertiary' : 'text-surface-dark';
        $faqBackgroundClass = $collection->faq_background === 'secondary' ? 'bg-surface-secondary' : 'bg-surface';
        $gradientClass = $inverted
            ? 'lg:[background:linear-gradient(to_right,var(--color-surface-secondary)_50%,var(--color-surface-dark)_50%)]'
            : 'lg:[background:linear-gradient(to_right,var(--color-surface-dark)_50%,var(--color-surface-secondary)_50%)]';
    @endphp

    <section class="relative flex min-h-[calc(100svh-80px)] overflow-hidden bg-surface-dark px-6 pb-16 pt-32 text-surface-tertiary md:px-12 lg:min-h-[1100px] lg:px-[80px] lg:pb-[150px] lg:pt-0">
        <div class="absolute inset-0">
            <picture class="absolute inset-0 size-full">
                @if ($collection->mobile_hero_image_path)
                    <source media="(max-width: 1023px)" srcset="{{ \App\Support\PublicImage::url($collection->mobile_hero_image_path, '') }}">
                @endif
                <img
                    src="{{ $heroImageUrl }}"
                    alt="{{ $heroImageAlt }}"
                    class="absolute left-0 top-0 h-full w-full object-cover portada-hero"
                >
            </picture>
        </div>

        <div class="relative z-10 mx-auto flex w-full max-w-[1280px] flex-col justify-end gap-12 lg:flex-row lg:items-end lg:justify-between">
            <h1 class="max-w-[620px] font-serif text-[58px] font-medium leading-[0.92] text-surface-tertiary sm:text-[76px] lg:text-[85px] lg:leading-[0.9]">
                {!! nl2br(e($localized($collectionPage->hero_title))) !!}
            </h1>

            <div class="flex max-w-[450px] flex-col gap-10 font-alt text-surface-tertiary lg:items-end lg:text-right">
                <p class="text-[18px] font-normal leading-[1.6] sm:text-[20px] sm:leading-[1.5]">
                    {{ $localized($collectionPage->hero_body) }}
                </p>

                @if ($localized($collectionPage->collections_cta_label) !== '')
                    <a href="{{ $collectionPage->collections_cta_url }}" class="text-base uppercase leading-none tracking-[0.15em] underline underline-offset-4 transition-colors hover:text-accent-soft">
                        {{ $localized($collectionPage->collections_cta_label) }} &rarr;
                    </a>
                @endif
            </div>
        </div>
    </section>

    <x-collection-nav :collections="$collections" :active="$collection->slug" />

    <section class="lg:px-[40px] xl:px-[65px] {{ $gradientClass }}">
        <div class="mx-auto w-full max-w-[1280px] lg:grid lg:grid-cols-2">
        <div class="{{ $leftPanelClass }} min-w-0 px-6 py-24 md:px-12 lg:pl-0 lg:pr-[80px] lg:py-[150px]">
            <div class="flex w-full flex-col gap-16 lg:gap-20">
                <p class="font-alt text-base uppercase leading-normal tracking-[0.15em]">
                    {{ $localized($collection->detail_eyebrow) }}
                </p>

                <h2 class="font-serif text-[58px] font-medium leading-[0.95] {{ $headlineTextClass }} sm:text-[76px] xl:text-[85px] xl:leading-[1]">
                    {!! $localized($collection->detail_headline) !!}
                </h2>

                <div class="whitespace-pre-line font-alt text-[20px] font-normal leading-[1.6]">
                    {{ $localized($collection->detail_body) }}
                </div>

                @if ($localized($collection->detail_cta_label) !== '')
                    <a href="{{ $collection->detail_cta_url }}" class="font-alt text-base uppercase leading-none tracking-[0.15em] text-accent-deep underline underline-offset-4 transition-colors hover:text-accent">
                        {{ $localized($collection->detail_cta_label) }} &rarr;
                    </a>
                @endif
            </div>
        </div>

        <div class="{{ $rightPanelClass }} flex min-w-0 flex-col justify-center px-6 py-24 md:px-12 lg:pl-[80px] lg:pr-0 lg:py-[150px]">
            <div class="flex w-full flex-col gap-16 lg:gap-20">
                <p class="font-alt text-base uppercase leading-normal tracking-[0.15em]">
                    {{ $localized($collectionPage->specifications_eyebrow) }}
                </p>

                <div>
                    @foreach ($collection->specifications as $specification)
                        <div class="border-t {{ $specBorderClass }} py-10 lg:py-[50px]">
                            <p class="font-alt text-[20px] font-normal uppercase leading-none text-accent-deep">
                                {{ $localized($specification->label) }}
                            </p>
                            <p class="mt-5 font-alt text-[20px] font-normal leading-[1.5] {{ $specValueClass }}">
                                {{ $localized($specification->value) }}
                            </p>
                        </div>
                    @endforeach
                    <div class="border-t {{ $specBorderClass }}"></div>
                </div>
            </div>
        </div>
        </div>
    </section>

    <x-collection-gallery-carousel :images="$galleryImages" />

    @php
        $finishCount = $collection->finishes->count();
        $finishesGridCols = $finishCount <= 3 ? 'lg:grid-cols-3' : 'lg:grid-cols-5';
    @endphp
    @if ($finishCount > 0 || $localized($collection->finishes_headline) !== '')
    <section class="bg-surface px-6 py-24 text-surface-dark md:px-12 lg:px-[65px] lg:py-[150px]">
        <div class="mx-auto flex max-w-[1280px] flex-col gap-16 lg:gap-20">
            <div class="flex flex-col gap-6">
                <h2 class="font-serif text-[52px] font-semibold italic leading-none sm:text-[65px]">
                    {{ $localized($collection->finishes_headline) }}
                </h2>
                <p class="max-w-[1200px] font-alt text-[20px] leading-[1.5]">
                    {{ $localized($collection->finishes_body) }}
                </p>
            </div>

            <div class="grid gap-8 md:grid-cols-2 {{ $finishesGridCols }} lg:gap-5">
                @foreach ($collection->finishes as $finish)
                    <article class="flex flex-col gap-5">
                        <div class="relative aspect-square overflow-hidden">
                            <img
                                src="{{ \App\Support\PublicImage::url($finish->image_path, 'images/collections/1280x1000_card_feature_wideplanks_wide-plank-european-oak-flooring-florida.webp') }}"
                                alt=""
                                class="absolute inset-0 size-full object-cover object-center"
                            >
                        </div>
                        <div class="flex flex-col gap-4">
                            <h3 class="font-alt text-[25px] uppercase leading-none tracking-[0.1em]">
                                {!! nl2br(e($localized($finish->name))) !!}
                            </h3>
                            @if ($localized($finish->subtitle) !== '')
                                <p class="font-alt text-base uppercase leading-none tracking-[0.15em]">
                                    {{ $localized($finish->subtitle) }}
                                </p>
                            @endif
                            <p class="font-alt text-[20px] leading-[1.5]">
                                {{ $localized($finish->description) }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    @if ($localized($collection->quote_text) !== '')
        <section class="relative overflow-hidden px-6 py-24 text-surface md:px-12 lg:px-[40px] lg:py-[150px] xl:px-[65px]">
            <img
                src="{{ \App\Support\PublicImage::url($collection->quote_image_path, 'images/collections/1280x1000_card_feature_wideplanks_wide-plank-european-oak-flooring-florida.webp') }}"
                alt=""
                class="absolute inset-0 size-full object-cover object-center"
            >

            <div class="relative mx-auto flex w-full max-w-[1280px] flex-col gap-14 lg:flex-row lg:items-end lg:gap-[10px]">
                <blockquote class="w-full font-serif text-[35px] font-medium leading-[50px] lg:flex-1">
                    {{ $localized($collection->quote_text) }}
                </blockquote>

                <div class="flex w-full flex-col gap-[20px] text-left font-alt text-surface lg:w-[504px] lg:shrink-0 lg:text-right">
                    <p class="text-base font-medium uppercase leading-none tracking-[0.15em]">
                        {{ $localized($collection->quote_context) }}
                    </p>
                    <p class="text-[20px] leading-[30px]">{!! nl2br(e($localized($collection->quote_details))) !!}</p>
                </div>
            </div>
        </section>
    @endif

    <x-collection-faq
        :heading="$localized($collection->faq_heading)"
        :items="$faqItems"
        :background="$faqBackgroundClass"
    />
</x-layouts.site>
