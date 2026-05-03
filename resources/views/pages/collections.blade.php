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
        $heroImageUrl = \App\Support\PublicImage::url($collectionPage->hero_image_path, $collectionPage->hero_image_path);
        $collections = $collectionPageItems->map(fn ($item): array => [
            'title' => data_get($item->title, $locale) ?: '',
            'description' => data_get($item->description, $locale) ?: '',
            'image' => $item->image_path,
            'layout_variant' => $item->layout_variant,
        ]);
        $specifications = collect($collectionPage->specifications ?: [])
            ->map(fn (array $specification): array => [
                'label' => data_get($specification, "label.{$locale}") ?: data_get($specification, 'label') ?: '',
                'value' => data_get($specification, "value.{$locale}") ?: data_get($specification, 'value') ?: '',
            ])
            ->filter(fn (array $specification): bool => $specification['label'] !== '' || $specification['value'] !== '')
            ->values();
        $storyParagraphs = collect([
            data_get($collectionPage->story_paragraph_one, $locale),
            data_get($collectionPage->story_paragraph_two, $locale),
        ])
            ->filter()
            ->values();
    @endphp

    <section class="relative flex min-h-[calc(100svh-80px)] overflow-hidden bg-surface-dark px-6 pb-16 pt-32 text-surface-tertiary md:px-12 lg:min-h-[1100px] lg:px-[80px] lg:pb-[150px] lg:pt-0">
        <div class="absolute inset-0">
            <img
                src="{{ $heroImageUrl }}"
                alt="{{ data_get($collectionPage->image_alt, $locale) }}"
                class="absolute left-0 top-0 h-full w-full object-cover object-center lg:h-[196%] lg:object-[center_30%]"
            >
            <div
                class="absolute inset-0"
                style="background-image: linear-gradient(90deg, rgba(154, 125, 80, 0.2) 0%, rgba(154, 125, 80, 0.2) 100%), linear-gradient(90deg, rgba(0, 0, 0, 0.2) 0%, rgba(0, 0, 0, 0.2) 100%);"
            ></div>
        </div>

        <div class="relative z-10 mx-auto flex w-full max-w-[1440px] flex-col justify-end gap-16 lg:flex-row lg:items-end lg:justify-between">
            <h1 class="font-serif text-[56px] font-medium leading-[0.92] text-surface-tertiary sm:text-[74px] lg:text-[100px] lg:leading-none">
                {{ data_get($collectionPage->hero_title, $locale) }}
            </h1>

            <p class="max-w-[450px] font-alt text-left text-[18px] font-normal leading-[1.6] text-surface-tertiary sm:text-[20px] sm:leading-[1.5] lg:text-right">
                {{ data_get($collectionPage->hero_body, $locale) }}
            </p>
        </div>
    </section>

    <section class="bg-surface-secondary px-6 py-20 text-surface-dark md:px-12 lg:px-0 lg:py-[150px]">
        <div class="mx-auto grid w-full max-w-[1440px] gap-16 lg:grid-cols-2 lg:gap-0">
            <div class="lg:px-20">
                <h2 class="max-w-[593px] font-serif text-[56px] font-medium leading-[0.92] text-surface-dark sm:text-[72px] lg:text-[95px] lg:leading-[0.95]">
                    {!! nl2br(e(data_get($collectionPage->story_headline, $locale))) !!}
                </h2>
            </div>

            <div class="lg:px-20">
                <div class="max-w-[593px] space-y-10 font-alt text-[22px] font-normal leading-[1.9] text-surface-dark sm:text-[24px] sm:leading-[2] lg:text-[25px] lg:leading-[2]">
                    @foreach ($storyParagraphs as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="bg-surface px-6 py-24 text-surface-dark md:px-12 lg:px-[65px] lg:py-[150px]">
        <div class="mx-auto flex w-full max-w-[1280px] flex-col gap-16 lg:gap-[80px]">
            <div class="flex flex-col gap-6 font-alt text-base uppercase leading-none tracking-[0.15em] sm:flex-row sm:items-center sm:justify-between">
                <h2>{{ data_get($collectionPage->collections_eyebrow, $locale) }}</h2>
                <a href="{{ $collectionPage->collections_cta_url }}" class="text-accent-deep underline underline-offset-4 transition-colors hover:text-accent">
                    {{ data_get($collectionPage->collections_cta_label, $locale) }} &rarr;
                </a>
            </div>

            <div class="grid gap-2.5 lg:grid-cols-12">
                @foreach ($collections as $collection)
                    <article class="{{ $collection['layout_variant'] === 'featured' ? 'lg:col-span-8 lg:row-span-2 lg:h-[782px] lg:p-[65px]' : 'lg:col-span-4 lg:h-[386px] lg:p-10' }} group relative flex min-h-[386px] overflow-hidden p-8 md:p-10">
                        <img
                            src="{{ \App\Support\PublicImage::url($collection['image'], $collection['image']) }}"
                            alt=""
                            class="absolute inset-0 size-full object-cover object-center transition-transform duration-700 group-hover:scale-105"
                        >
                        <div class="absolute inset-0 bg-black/10"></div>

                        <div class="relative z-10 mt-auto w-full text-surface-tertiary">
                            <h3 class="font-serif text-[36px] font-semibold italic leading-[0.95] sm:text-[40px]">
                                {!! nl2br(e($collection['title'])) !!}
                            </h3>
                            <p class="mt-[15px] font-alt text-[14px] uppercase leading-[1.35] tracking-[0.1em] sm:text-base">
                                {{ $collection['description'] }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="grid lg:grid-cols-2">
        <div class="bg-surface-dark px-6 py-20 text-surface-tertiary md:px-12 lg:min-h-[1040px] lg:px-20 lg:py-[150px]">
            <div class="flex max-w-[637px] flex-col gap-16 lg:gap-20">
                <p class="font-alt text-base uppercase leading-none tracking-[0.15em]">
                    {{ data_get($collectionPage->finish_eyebrow, $locale) }}
                </p>

                <h2 class="font-serif text-[56px] font-medium leading-[0.95] sm:text-[72px] lg:text-[100px] lg:leading-none">
                    {{ data_get($collectionPage->finish_headline_first, $locale) }}<br>
                    <span class="text-accent-deep">{{ data_get($collectionPage->finish_headline_emphasis, $locale) }}</span><br>
                    {!! nl2br(e(data_get($collectionPage->finish_headline_rest, $locale))) !!}
                </h2>

                <p class="font-alt text-[22px] leading-[1.6] sm:text-[25px] sm:leading-[1.4]">
                    {!! nl2br(e(data_get($collectionPage->finish_body, $locale))) !!}
                </p>

                <a href="{{ $collectionPage->finish_cta_url }}" class="font-alt text-base uppercase leading-none tracking-[0.15em] text-accent-deep underline underline-offset-4 transition-colors hover:text-accent">
                    {{ data_get($collectionPage->finish_cta_label, $locale) }} &rarr;
                </a>
            </div>
        </div>

        <div class="bg-surface-secondary px-6 py-20 text-surface-dark md:px-12 lg:min-h-[1040px] lg:px-20 lg:py-[150px]">
            <div class="flex max-w-[560px] flex-col gap-16 lg:gap-20">
                <p class="font-alt text-base uppercase leading-none tracking-[0.15em]">
                    {{ data_get($collectionPage->specifications_eyebrow, $locale) }}
                </p>

                <div>
                    @foreach ($specifications as $specification)
                        <div class="border-t border-surface-dark/20 py-10 lg:py-[50px]">
                            <p class="font-alt text-base uppercase leading-none text-accent-deep">
                                {{ $specification['label'] }}
                            </p>
                            <p class="mt-5 font-alt text-[22px] leading-[1.5] text-surface-dark sm:text-[25px] sm:leading-[2]">
                                {{ $specification['value'] }}
                            </p>
                        </div>
                    @endforeach
                    <div class="border-t border-surface-dark/20"></div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.site>
