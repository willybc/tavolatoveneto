<header class="relative h-20 w-full bg-surface-dark text-surface-tertiary">
    <nav class="mx-auto flex h-full w-full max-w-[1440px] items-center justify-between px-6 font-alt text-base font-normal uppercase leading-none tracking-[0.15em] md:px-12 lg:px-[100px]">
        <div class="hidden items-center gap-[30px] lg:flex">
            <a href="#collections" class="transition-colors hover:text-accent-soft">{{ __('site.nav.collections') }}</a>
            <a href="#about-us" class="transition-colors hover:text-accent-soft">{{ __('site.nav.about_us') }}</a>
        </div>

        <a href="{{ route('home') }}" aria-label="{{ __('site.nav.home') }}" class="absolute left-1/2 top-1/2 flex h-20 w-[220px] -translate-x-1/2 -translate-y-1/2 items-center justify-center">
            <img src="{{ asset('images/logo.svg') }}" alt="Tavolato Veneto" class="h-[52px] w-auto" />
        </a>

        <div class="ml-auto hidden items-center gap-[30px] lg:flex">
            <a href="#trade" class="transition-colors hover:text-accent-soft">{{ __('site.nav.trade') }}</a>
            <a href="#contact" class="transition-colors hover:text-accent-soft">{{ __('site.nav.contact') }}</a>
            <div class="flex items-center gap-2 text-sm font-bold tracking-[0.15em]" aria-label="{{ __('site.nav.language') }}">
                <a href="{{ route('home') }}" class="transition-colors hover:text-accent-soft {{ app()->getLocale() === 'en' ? 'text-accent-soft' : '' }}">EN</a>
                <span class="text-surface-tertiary/50">/</span>
                <a href="{{ route('localized.home', ['locale' => 'es']) }}" class="transition-colors hover:text-accent-soft {{ app()->getLocale() === 'es' ? 'text-accent-soft' : '' }}">ES</a>
                <span class="text-surface-tertiary/50">/</span>
                <a href="{{ route('localized.home', ['locale' => 'it']) }}" class="transition-colors hover:text-accent-soft {{ app()->getLocale() === 'it' ? 'text-accent-soft' : '' }}">IT</a>
            </div>
        </div>

        <button type="button" class="ml-auto flex size-10 items-center justify-center lg:hidden" aria-label="{{ __('site.nav.open_menu') }}">
            <span class="flex w-6 flex-col gap-1.5">
                <span class="h-px w-full bg-current"></span>
                <span class="h-px w-full bg-current"></span>
            </span>
        </button>
    </nav>
</header>
