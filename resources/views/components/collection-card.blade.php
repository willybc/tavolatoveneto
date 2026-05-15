@props([
    'collection',
    'variant' => 'standard',
])

@php
    $isFeatured = $variant === 'featured';
    $heightClass = $isFeatured ? 'lg:h-[782px]' : 'lg:h-[386px]';
    $paddingClass = $isFeatured ? 'lg:p-[65px]' : 'lg:p-10';
    $tag = isset($collection['url']) ? 'a' : 'article';
@endphp

<{{ $tag }}
    @if (isset($collection['url']))
        href="{{ $collection['url'] }}"
    @endif
    {{ $attributes->merge(['class' => "{$heightClass} {$paddingClass} group relative flex min-h-[386px] overflow-hidden p-8 md:p-10"]) }}
>
    <img
        src="{{ \App\Support\PublicImage::url($collection['image'], $collection['image']) }}"
        alt=""
        class="absolute inset-0 size-full object-cover object-center transition-transform duration-700 group-hover:scale-105"
    >
    <div class="absolute inset-0 bg-black/10"></div>

    <div class="relative z-10 mt-auto flex w-full flex-col gap-[15px] text-surface-tertiary">
        <h3 class="font-serif text-[36px] font-semibold italic leading-[0.95] sm:text-[40px]">
            {!! nl2br(e($collection['title'])) !!}
        </h3>
        <p class="font-alt text-[14px] uppercase leading-[1.35] tracking-[0.1em] sm:text-base">
            {{ $collection['description'] }}
        </p>
    </div>
</{{ $tag }}>
