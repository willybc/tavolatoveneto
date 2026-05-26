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
        $heroImageUrl = \App\Support\PublicImage::url($collectionPage->hero_image_path, $collectionPage->hero_image_path);
        $collectionCards = $collections
            ->map(fn ($item): array => [
                'title' => $localized($item->card_title) ?: $localized($item->title),
                'description' => $localized($item->description),
                'image' => $item->image_path,
                'layout_variant' => $item->layout_variant,
                'url' => route('collections.show', ['collection' => $item]),
            ])
            ->filter(fn (array $collection): bool => $collection['title'] !== '')
            ->values();
        $featuredCollection = $collectionCards->first();
        $sideCollections = $collectionCards->slice(1, 2)->values();
        $bottomCollections = $collectionCards->slice(3, 3)->values();
        $specifications = $collectionSpecificationItems
            ->map(fn ($specification): array => [
                'label' => $localized($specification->label),
                'value' => $localized($specification->value),
            ])
            ->filter(fn (array $specification): bool => $specification['label'] !== '' || $specification['value'] !== '')
            ->values();
        $galleryImages = $collectionPage->galleryItems->values();
        $faqItems = $collectionPage->faqItems
            ->map(fn ($item): array => [
                'question' => $localized($item->question),
                'answer' => $localized($item->answer),
            ])
            ->filter(fn (array $item): bool => $item['question'] !== '' && $item['answer'] !== '')
            ->values();
    @endphp

    <section class="relative flex min-h-[calc(100svh-80px)] overflow-hidden bg-surface-dark px-6 pb-16 pt-32 text-surface-tertiary md:px-12 lg:min-h-[1100px] lg:px-[80px] lg:pb-[150px] lg:pt-0">
        <div class="absolute inset-0">
            <picture class="absolute inset-0 size-full">
                @if ($collectionPage->mobile_hero_image_path)
                    <source media="(max-width: 1023px)" srcset="{{ \App\Support\PublicImage::url($collectionPage->mobile_hero_image_path, '') }}">
                @endif
                <img
                    src="{{ $heroImageUrl }}"
                    alt="{{ $localized($collectionPage->image_alt) }}"
                    class="absolute left-0 top-0 h-full w-full object-cover portada-hero"
                >
            </picture>
        </div>

        <div class="relative z-10 mx-auto flex w-full max-w-[1280px] flex-col justify-end gap-12 lg:flex-row lg:items-end lg:justify-between">
            <h1 class="max-w-[620px] font-serif text-[42px] font-medium leading-[0.92] text-surface-tertiary sm:text-[76px] lg:text-[85px] lg:leading-none">
                {!! nl2br(e($localized($collectionPage->hero_title))) !!}
            </h1>

            <div class="flex max-w-[450px] flex-col gap-10 font-alt text-surface-tertiary lg:items-end lg:text-right">
                <p class="text-[18px] font-normal leading-[1.6] sm:text-[20px] sm:leading-[1.5]">
                    {{ $localized($collectionPage->hero_body) }}
                </p>

                @if ($localized($collectionPage->collections_cta_label) !== '')
                    <a href="{{ $collectionPage->collections_cta_url }}" class="hidden text-base uppercase leading-none tracking-[0.15em] underline underline-offset-4 transition-colors hover:text-accent-soft lg:inline">
                        {{ $localized($collectionPage->collections_cta_label) }} &rarr;
                    </a>
                @endif
            </div>
        </div>
    </section>

    <x-collection-nav :collections="$collections" active="all" />
    <section id="collections-grid" class="bg-surface px-6 py-24 text-surface-dark md:px-12 lg:px-[65px] lg:py-[150px]">
        <div class="mx-auto flex w-full max-w-[1280px] flex-col gap-16 lg:gap-[80px]">
            <div class="grid gap-10 lg:grid-cols-2 lg:items-start lg:justify-between">
                <h2 class="font-serif text-[52px] font-medium leading-[0.95] sm:text-[65px]">
                    {!! nl2br(e($localized($collectionPage->story_headline))) !!}
                </h2>

                <p class="font-alt text-[20px] leading-[1.7] lg:text-right">
                    {!! nl2br(e($localized($collectionPage->story_paragraph_one))) !!}
                </p>
            </div>

            <div class="flex flex-col gap-2.5">
                <div class="grid gap-2.5 lg:grid-cols-[62.5%_1fr]">
                    @if ($featuredCollection)
                        <x-collection-card :collection="$featuredCollection" variant="featured" />
                    @endif

                    <div class="grid gap-2.5">
                        @foreach ($sideCollections as $collection)
                            <x-collection-card :collection="$collection" />
                        @endforeach
                    </div>
                </div>

                <div class="grid gap-2.5 lg:grid-cols-3">
                    @foreach ($bottomCollections as $collection)
                        <x-collection-card :collection="$collection" variant="compact" />
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="bg-surface-dark text-surface-tertiary lg:px-[40px] xl:px-[65px]">
        <div class="mx-auto w-full max-w-[1280px] lg:grid lg:grid-cols-2">
        <div class="min-w-0 px-6 py-24 md:px-12 lg:pl-0 lg:pr-[80px] lg:py-[150px]">
            <h2 class="w-full font-serif text-[58px] font-medium leading-[0.95] text-surface sm:text-[76px] xl:text-[85px] xl:leading-[0.95]">
                {{ $localized($collectionPage->finish_headline_first) }}<br>
                <span class="text-accent-soft">{{ $localized($collectionPage->finish_headline_emphasis) }}</span>
            </h2>
        </div>

        <div class="flex min-w-0 flex-col justify-center gap-20 px-6 py-24 md:px-12 lg:pl-[80px] lg:pr-0 lg:py-[150px]">
            <p class="w-full font-alt text-[20px] font-normal leading-[1.7] text-surface-tertiary">
                {{ $localized($collectionPage->finish_body) }}
            </p>

            <div class="w-full">
                <div class="flex flex-col gap-[25px]">
                    <div class="h-px w-full bg-surface-tertiary/20"></div>
                    @foreach ($specifications as $specification)
                        <div class="py-5 font-alt text-base uppercase leading-normal tracking-[0.15em]">
                        <p>{{ $specification['label'] }}</p>
                        @if ($specification['value'] !== '')
                            <p class="mt-2 text-sm tracking-[0.1em] text-surface-tertiary/75">{{ $specification['value'] }}</p>
                        @endif
                        </div>
                        <div class="h-px w-full bg-surface-tertiary/20"></div>
                    @endforeach
                </div>
            </div>
        </div>
        </div>
    </section>

    <x-collection-gallery-carousel :images="$galleryImages" />
    <x-collection-faq
        :heading="$localized($collectionPage->faq_heading)"
        :items="$faqItems"
    />
</x-layouts.site>
