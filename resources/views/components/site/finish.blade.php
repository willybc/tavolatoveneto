@props(['finish' => null])

@php
    $locale = app()->getLocale();
    $features = data_get($finish?->features, $locale) ?: [
        __('site.finish.features.naturally_dried'),
        __('site.finish.features.no_film'),
        __('site.finish.features.performance'),
        __('site.finish.features.environments'),
    ];
@endphp

<section class="grid min-h-[900px] lg:grid-cols-2">
    <div class="bg-surface-secondary px-6 py-24 text-surface-dark md:px-12 lg:min-h-[1092px] lg:px-[80px] lg:py-[150px]">
        <div class="max-w-[560px]">
            <p class="font-alt text-base uppercase leading-none tracking-[0.15em]">
                {{ data_get($finish?->eyebrow, $locale) ?: __('site.finish.eyebrow') }}
            </p>

            <h2 class="mt-[50px] font-serif text-[72px] font-medium leading-[0.95] md:text-[96px] lg:text-[120px] lg:leading-none">
                <span class="block">{{ data_get($finish?->headline_first, $locale) ?: __('site.finish.headline_first') }}</span>
                <span class="italic text-accent-deep">{{ data_get($finish?->headline_emphasis, $locale) ?: __('site.finish.headline_emphasis') }}</span>
                <span> {{ data_get($finish?->headline_rest, $locale) ?: __('site.finish.headline_rest') }}</span>
            </h2>

            <p class="mt-[50px] font-alt text-xl leading-[1.8] md:text-[25px] md:leading-[2]">
                {!! nl2br(e(data_get($finish?->body, $locale) ?: __('site.finish.body'))) !!}
            </p>
        </div>
    </div>

    <div class="flex items-center bg-surface-dark px-6 py-24 text-surface-tertiary md:px-12 lg:min-h-[1092px] lg:px-[80px] lg:py-[150px]">
        <div class="w-full">
            @foreach ($features as $feature)
                <div class="border-t border-surface-tertiary/20 py-[50px]">
                    <p class="font-alt text-base font-medium uppercase leading-none tracking-[0.15em]">
                        {{ $feature }}
                    </p>
                </div>
            @endforeach

            <div class="border-t border-surface-tertiary/20"></div>
        </div>
    </div>
</section>
