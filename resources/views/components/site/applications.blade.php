@props([
    'application' => null,
    'items' => collect(),
])

@php
    $locale = app()->getLocale();
    $section = $application;
    $applications = $items->map(function ($item) use ($locale) {
        return [
            'image' => $item->image_path,
            'eyebrow' => data_get($item->eyebrow, $locale),
            'title' => data_get($item->title, $locale),
            'body' => data_get($item->body, $locale),
            'align' => $item->alignment === 'right' ? 'items-start lg:items-end' : 'items-start',
            'content' => $item->content_offset ?: ($item->alignment === 'right' ? 'lg:mr-[260px]' : 'lg:ml-16'),
            'imageClass' => 'object-cover '.$item->image_position,
            'overlay' => $item->overlay_variant === 'warm' ? 'bg-gradient-to-l from-[#6d5742]/40 to-[#27180a]/40' : 'bg-accent-deep/20',
        ];
    });
@endphp

<section id="applications" class="border-b border-surface-dark/20 bg-surface px-6 py-24 md:px-12 lg:px-[65px] lg:py-[150px]">
    <div class="mx-auto w-full max-w-[1280px]">
        <p class="font-alt text-base uppercase leading-none tracking-[0.15em] text-surface-dark">
            {{ data_get($section?->eyebrow, $locale) }}
        </p>

        <div class="mt-16 flex flex-col gap-2.5 lg:mt-20">
            @foreach ($applications as $applicationItem)
                <article class="relative flex min-h-[520px] overflow-hidden px-8 py-16 md:px-16 lg:h-[600px] lg:px-[100px] lg:py-0 {{ $applicationItem['align'] }}">
                    <img
                        src="{{ \App\Support\PublicImage::url($applicationItem['image'], 'images/applications/1280x600_home_application_parquet_patterns_wood-flooring.webp') }}"
                        alt=""
                        class="absolute inset-0 size-full max-w-none {{ $applicationItem['imageClass'] }}"
                    >
                    <div class="absolute inset-0 {{ $applicationItem['overlay'] }}"></div>
                    <div class="absolute inset-0 bg-black/10"></div>

                    <div class="relative z-10 flex h-full w-full flex-col justify-end text-surface-tertiary lg:justify-center {{ $applicationItem['content'] }}">
                        <div class="max-w-[450px]">
                            <p class="font-alt text-base uppercase leading-none tracking-[0.15em]">
                                {{ $applicationItem['eyebrow'] }}
                            </p>

                            <h2 class="mt-5 whitespace-pre-line font-serif text-[52px] font-semibold italic leading-none md:text-[65px]">
                                {{ $applicationItem['title'] }}
                            </h2>

                            <p class="mt-[50px] whitespace-pre-line font-alt text-lg leading-[1.5] md:text-xl md:leading-[1.5]">
                                {{ $applicationItem['body'] }}
                            </p>

                            <a href="{{ $section?->cta_url ?: route('request-samples') }}" class="mt-[50px] inline-block font-alt text-base uppercase leading-none tracking-[0.15em] underline underline-offset-4 transition-colors hover:text-accent-soft">
                                {{ data_get($section?->cta_label, $locale) }} &rarr;
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
