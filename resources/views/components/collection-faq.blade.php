@props([
    'heading' => '',
    'items' => collect(),
    'background' => 'bg-surface',
    'textColor' => 'text-surface-dark',
    'dividerColor' => 'border-surface-dark/30',
    'questionColor' => 'text-accent-deep',
])

@php
    $faqItems = collect($items)
        ->filter(fn (array $item): bool => ($item['question'] ?? '') !== '' && ($item['answer'] ?? '') !== '')
        ->values();
@endphp

@if ($faqItems->isNotEmpty())
    <section class="{{ $background }} px-6 py-20 {{ $textColor }} md:px-12 lg:px-12 lg:py-[150px]">
        <div class="mx-auto flex w-full max-w-[1280px] flex-col gap-10">
            @if ($heading !== '')
                <h2 class="min-w-full font-serif text-[52px] font-semibold italic leading-[1] lg:text-[65px] lg:leading-[65px]">
                    {{ $heading }}
                </h2>
            @endif

            <div class="w-full">
                @foreach ($faqItems as $item)
                    <div
                        x-data="{ open: false }"
                        class="{{ ! $loop->last ? 'border-b' : '' }} {{ $dividerColor }}"
                    >
                        <button
                            type="button"
                            class="group flex w-full cursor-pointer items-center gap-4 py-[50px] text-left"
                            x-on:click="open = ! open"
                            x-bind:aria-expanded="open.toString()"
                        >
                            <span class="min-w-0 flex-1 font-alt text-[22px] font-medium uppercase leading-[1.4] transition-opacity duration-200 group-hover:opacity-75 {{ $questionColor }} lg:text-[25px]">
                                {{ $item['question'] }}
                            </span>
                            <span class="relative block h-5 w-6 shrink-0 transition-opacity duration-200 group-hover:opacity-75" aria-hidden="true">
                                <img
                                    src="{{ asset('images/icons/faq-xmark.svg') }}"
                                    alt=""
                                    x-show="open"
                                    class="absolute inset-0 h-5 w-6"
                                >
                                <img
                                    src="{{ asset('images/icons/faq-chevron-down.svg') }}"
                                    alt=""
                                    x-show="! open"
                                    class="absolute left-0 top-1/2 h-[14px] w-6 -translate-y-1/2"
                                >
                            </span>
                        </button>

                        <div
                            x-show="open"
                            x-transition:enter="transition duration-300 ease-out"
                            x-transition:enter-start="-translate-y-2 opacity-0"
                            x-transition:enter-end="translate-y-0 opacity-100"
                            x-transition:leave="transition duration-200 ease-in"
                            x-transition:leave-start="translate-y-0 opacity-100"
                            x-transition:leave-end="-translate-y-2 opacity-0"
                        >
                            <div class="pb-[50px]">
                                <div class="font-alt text-[20px] font-normal {{ $textColor }}">
                                    @foreach (preg_split('/\R+/', trim($item['answer'])) as $paragraph)
                                        @if ($paragraph !== '')
                                            <p class="leading-[30px]">{{ $paragraph }}</p>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
