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
    <section class="{{ $background }} px-6 py-24 {{ $textColor }} md:px-12 lg:px-[65px] lg:py-[150px]">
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
                            class="group flex w-full cursor-pointer items-start gap-4 py-[50px] text-left md:items-center"
                            x-on:click="open = ! open"
                            x-bind:aria-expanded="open.toString()"
                        >
                            <span class="min-w-0 flex-1 font-alt text-[20px] font-normal uppercase leading-[1.4] transition-opacity duration-200 group-hover:opacity-75 {{ $questionColor }}">
                                {{ $item['question'] }}
                            </span>
                            <span class="relative mt-1 block h-3.5 w-4 shrink-0 transition-opacity duration-200 group-hover:opacity-75 md:mt-0 md:h-5 md:w-6" aria-hidden="true">
                                <img
                                    src="{{ asset('images/icons/faq-xmark.svg') }}"
                                    alt=""
                                    x-show="open"
                                    class="absolute inset-0 h-3.5 w-4 md:h-5 md:w-6"
                                >
                                <img
                                    src="{{ asset('images/icons/faq-chevron-down.svg') }}"
                                    alt=""
                                    x-show="! open"
                                    class="absolute left-0 top-1/2 h-[10px] w-4 -translate-y-1/2 md:h-[14px] md:w-6"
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
