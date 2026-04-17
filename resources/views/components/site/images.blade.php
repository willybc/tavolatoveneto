@php
    $images = [
        [
            'src' => 'images/gallery/dining.png',
            'class' => 'object-cover object-center',
        ],
        [
            'src' => 'images/gallery/stairs.png',
            'class' => 'object-cover object-[50%_58%]',
        ],
        [
            'src' => 'images/gallery/wall.png',
            'class' => 'object-cover object-[50%_55%]',
        ],
    ];
@endphp

<section class="bg-surface-dark">
    <div class="grid gap-2.5">
        <div class="relative h-[520px] overflow-hidden lg:h-[800px]">
            <img
                src="{{ asset('images/gallery/kitchen.png') }}"
                alt=""
                class="absolute inset-0 size-full max-w-none object-cover object-center"
            >
        </div>

        <div class="grid gap-2.5 md:grid-cols-3">
            @foreach ($images as $image)
                <div class="relative h-[320px] overflow-hidden lg:h-[390px]">
                    <img
                        src="{{ asset($image['src']) }}"
                        alt=""
                        class="absolute inset-0 size-full max-w-none {{ $image['class'] }}"
                    >
                </div>
            @endforeach
        </div>
    </div>
</section>
