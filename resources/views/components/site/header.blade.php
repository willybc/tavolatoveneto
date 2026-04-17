<header class="relative h-20 w-full bg-surface-dark text-surface-tertiary">
    <nav class="mx-auto flex h-full w-full max-w-[1440px] items-center justify-between px-6 font-alt text-base font-normal uppercase leading-none tracking-[0.15em] md:px-12 lg:px-[100px]">
        <div class="hidden items-center gap-[30px] lg:flex">
            <a href="#collections" class="transition-colors hover:text-accent-soft">Collections</a>
            <a href="#about-us" class="transition-colors hover:text-accent-soft">About Us</a>
        </div>

        <a href="{{ route('home') }}" aria-label="Tavolato Veneto home" class="absolute left-1/2 top-1/2 flex h-20 w-[220px] -translate-x-1/2 -translate-y-1/2 items-center justify-center">
            <img src="{{ asset('images/logo.svg') }}" alt="Tavolato Veneto" class="h-[52px] w-auto" />
        </a>

        <div class="ml-auto hidden items-center gap-[30px] lg:flex">
            <a href="#trade" class="transition-colors hover:text-accent-soft">Trade</a>
            <a href="#contact" class="transition-colors hover:text-accent-soft">Contact</a>
            <button type="button" class="flex items-center gap-2 text-sm font-bold tracking-[0.15em] transition-colors hover:text-accent-soft">
                ENG
                <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M7 10L12 15L17 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="square" stroke-linejoin="round" />
                </svg>
            </button>
        </div>

        <button type="button" class="ml-auto flex size-10 items-center justify-center lg:hidden" aria-label="Open menu">
            <span class="flex w-6 flex-col gap-1.5">
                <span class="h-px w-full bg-current"></span>
                <span class="h-px w-full bg-current"></span>
            </span>
        </button>
    </nav>
</header>
