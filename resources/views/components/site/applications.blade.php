@props([
    'application' => null,
    'items' => collect(),
])

@php
    $locale = app()->getLocale();
    $section = $application;
    $applications = $items->map(function ($item) use ($locale) {
        $title = trim((string) data_get($item->title, $locale));
        $body = trim((string) data_get($item->body, $locale));
        $contentOffset = $item->content_offset;

        if ($item->alignment === 'right' && $contentOffset === 'lg:mr-[260px]') {
            $contentOffset = 'lg:mr-16';
        }

        return [
            'image' => $item->image_path,
            'eyebrow' => data_get($item->eyebrow, $locale),
            'title' => preg_replace("/\R+/", "\n", $title),
            'body' => preg_replace("/\R+/", "\n", $body),
            'align' => $item->alignment === 'right' ? 'items-start lg:items-end' : 'items-start',
            'content' => $contentOffset ?: ($item->alignment === 'right' ? 'lg:mr-16' : 'lg:ml-16'),
            'content_inner_align' => $item->alignment === 'right' ? 'lg:ml-auto lg:text-left' : 'lg:text-left',
            'imageClass' => 'object-cover '.$item->image_position,
            'overlay' => $item->overlay_variant === 'warm' ? '' : 'bg-accent-deep/20',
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
                    <div class="absolute inset-0"></div>

                    <div class="relative z-10 flex h-full w-full flex-col justify-end text-surface-tertiary lg:justify-center {{ $applicationItem['content'] }}">
                        <div class="w-full max-w-[450px] {{ $applicationItem['content_inner_align'] }}">
                            <p class="font-alt text-base uppercase leading-none tracking-[0.15em]">
                                {{ $applicationItem['eyebrow'] }}
                            </p>

                            <h2 class="mt-5 font-serif text-[52px] font-semibold italic leading-none md:text-[65px]">
                                {!! nl2br(e($applicationItem['title'])) !!}
                            </h2>

                            <p class="mt-[50px] font-alt text-lg leading-[1.5] md:text-xl md:leading-[1.5]">
                                {!! nl2br(e($applicationItem['body'])) !!}
                            </p>

                            <a href="{{ $section?->cta_url ?: route('request-samples') }}" class="mt-8 inline-block font-alt text-base uppercase leading-none tracking-[0.15em] underline underline-offset-4 transition-colors hover:text-accent-soft">
                                {{ data_get($section?->cta_label, $locale) }} &rarr;
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
