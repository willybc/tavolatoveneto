@props([
    'siteSettings' => null,
])

@php
    $contactPhone = $siteSettings?->contact_phone ?: __('site.footer.contact.phone');
    $contactEmail = $siteSettings?->contact_email ?: __('site.footer.contact.email');
    $contactPhoneHref = preg_replace('/[^+0-9]/', '', $contactPhone);
@endphp

<footer id="contact" class="bg-surface-dark px-6 py-20 text-surface-tertiary sm:px-10 lg:px-12 lg:py-[100px]">
    <div class="grid gap-16 lg:grid-cols-2 lg:gap-6">
        <div class="flex min-w-0 flex-col justify-between gap-20 lg:gap-40">
            <div class="flex flex-col gap-8">
                <p class="font-alt text-[12px] font-medium uppercase leading-[1.4] tracking-[0.15em]">
                    {{ __('site.footer.collections.heading') }}
                </p>

                <nav class="flex max-w-[620px] flex-wrap items-center gap-x-3 gap-y-3 font-alt text-[28px] font-normal leading-[1.2] tracking-normal" aria-label="{{ __('site.footer.collections.heading') }}">
                    @foreach (__('site.footer.collections.items') as $item)
                        <a href="#collections" class="{{ $loop->iteration === 2 ? 'relative pb-3' : '' }}">
                            <span class="relative z-10">{{ $item }}</span>
                            @if ($loop->iteration === 2)
                                <span class="absolute bottom-0 left-0 h-3 w-full bg-accent-soft/40" aria-hidden="true"></span>
                            @endif
                        </a>

                        @unless ($loop->last)
                            <span class="text-accent-soft/70" aria-hidden="true">/</span>
                        @endunless
                    @endforeach
                </nav>
            </div>

            <nav class="flex flex-wrap gap-x-6 gap-y-3 font-alt text-[12px] font-medium uppercase leading-[1.4] tracking-[0.15em]" aria-label="{{ __('site.footer.legal.heading') }}">
                @foreach (__('site.footer.legal.items') as $item)
                    <a href="#">{{ $item }}</a>
                @endforeach
            </nav>
        </div>

        <div class="flex min-w-0 flex-col justify-between gap-20">
            <div class="grid gap-12 sm:grid-cols-3 sm:items-start">
                <div class="flex flex-col gap-8 uppercase">
                    <p class="font-alt text-[12px] font-medium leading-[1.4] tracking-[0.15em]">
                        {{ __('site.footer.contact.heading') }}
                    </p>

                    <div class="flex flex-col gap-1 font-alt text-[16px] font-normal leading-normal tracking-[0.15em]">
                        <a href="tel:{{ $contactPhoneHref }}" class="text-accent-deep">{{ $contactPhone }}</a>
                        <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>
                    </div>
                </div>

                <div class="flex flex-col gap-8 sm:items-end sm:text-right">
                    <p class="font-alt text-[12px] font-medium uppercase leading-[1.4] tracking-[0.15em]">
                        {{ __('site.footer.applications.heading') }}
                    </p>

                    <nav class="flex flex-col gap-5 font-alt text-[14px] font-normal leading-[1.4]" aria-label="{{ __('site.footer.applications.heading') }}">
                        @foreach (__('site.footer.applications.items') as $item)
                            <a href="#applications">{{ $item }}</a>
                        @endforeach
                    </nav>
                </div>

                <div class="flex flex-col gap-8 sm:items-end sm:text-right">
                    <p class="font-alt text-[12px] font-medium uppercase leading-[1.4] tracking-[0.15em]">
                        {{ __('site.footer.trade.heading') }}
                    </p>

                    <nav class="flex flex-col gap-5 font-alt text-[14px] font-normal leading-[1.4]" aria-label="{{ __('site.footer.trade.heading') }}">
                        @foreach (__('site.footer.trade.items') as $item)
                            <a href="#trade">{{ $item }}</a>
                        @endforeach
                    </nav>
                </div>
            </div>

            <div class="flex items-end justify-between gap-6">
                <p class="font-alt text-[12px] font-medium uppercase leading-[1.4] tracking-[0.15em]">
                    {{ __('site.footer.copyright') }}
                </p>

                <a href="#" class="flex size-8 items-center justify-center text-[24px] leading-none text-accent-soft" aria-label="{{ __('site.footer.back_to_top') }}">
                    &uarr;
                </a>
            </div>
        </div>
    </div>
</footer>
