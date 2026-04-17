@php
    $applications = [
        [
            'image' => 'images/applications/parquet-patterns.png',
            'eyebrow' => __('site.applications.items.parquet.eyebrow'),
            'title' => __('site.applications.items.parquet.title'),
            'body' => __('site.applications.items.parquet.body'),
            'align' => 'items-start',
            'content' => 'lg:ml-16',
            'imageClass' => 'object-cover object-[50%_54%]',
            'overlay' => 'bg-accent-deep/20',
        ],
        [
            'image' => 'images/applications/wall-panels.png',
            'eyebrow' => __('site.applications.items.wall.eyebrow'),
            'title' => __('site.applications.items.wall.title'),
            'body' => __('site.applications.items.wall.body'),
            'align' => 'items-start lg:items-end',
            'content' => 'lg:mr-[260px]',
            'imageClass' => 'object-cover object-[50%_55%]',
            'overlay' => 'bg-gradient-to-l from-[#6d5742]/40 to-[#27180a]/40',
        ],
    ];
@endphp

<section id="applications" class="border-b border-surface-dark bg-surface px-6 py-24 md:px-12 lg:px-[65px] lg:py-[150px]">
    <div class="mx-auto w-full max-w-[1280px]">
        <p class="font-alt text-base uppercase leading-none tracking-[0.15em] text-surface-dark">
            {{ __('site.applications.eyebrow') }}
        </p>

        <div class="mt-16 flex flex-col gap-2.5 lg:mt-20">
            @foreach ($applications as $application)
                <article class="relative flex min-h-[520px] overflow-hidden px-8 py-16 md:px-16 lg:h-[600px] lg:px-[100px] lg:py-0 {{ $application['align'] }}">
                    <img
                        src="{{ asset($application['image']) }}"
                        alt=""
                        class="absolute inset-0 size-full max-w-none {{ $application['imageClass'] }}"
                    >
                    <div class="absolute inset-0 {{ $application['overlay'] }}"></div>
                    <div class="absolute inset-0 bg-black/10"></div>

                    <div class="relative z-10 flex h-full w-full flex-col justify-end text-surface-tertiary lg:justify-center {{ $application['content'] }}">
                        <div class="max-w-[450px]">
                            <p class="font-alt text-base uppercase leading-none tracking-[0.15em]">
                                {{ $application['eyebrow'] }}
                            </p>

                            <h2 class="mt-5 whitespace-pre-line font-serif text-[52px] font-semibold italic leading-none md:text-[65px]">
                                {{ $application['title'] }}
                            </h2>

                            <p class="mt-[50px] whitespace-pre-line font-alt text-lg leading-[1.5] md:text-xl md:leading-[1.5]">
                                {{ $application['body'] }}
                            </p>

                            <a href="#trade" class="mt-[50px] inline-block font-alt text-base uppercase leading-none tracking-[0.15em] underline underline-offset-4 transition-colors hover:text-accent-soft">
                                {{ __('site.applications.cta') }} &rarr;
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
