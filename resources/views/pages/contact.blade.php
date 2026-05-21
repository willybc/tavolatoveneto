<x-layouts.site
    :title="$title"
    :description="$description"
    :canonical="$canonical"
    :alternates="$alternates"
    :x-default="$xDefault"
    :og-image="$ogImage"
    :site-settings="$siteSettings"
    :header-links="$headerLinks"
    :home-footer-links="$homeFooterLinks"
>
    @php
        $locale = app()->getLocale();
        $contactEmail = $siteSettings?->contact_email ?: __('site.footer.contact.email');
        $contactFormAction = route('contact.store');
        $heroImageUrl = \App\Support\PublicImage::url($contactPage?->image_path, 'images/contact/1600x500_contact_form_luxury-residential-flooring-miami.webp');
        $infoParagraphs = [
            data_get($contactPage?->info_paragraph_one, $locale) ?: __('site.contact.info.paragraphs.0'),
            data_get($contactPage?->info_paragraph_two, $locale) ?: __('site.contact.info.paragraphs.1'),
        ];
        $profileOptions = data_get($contactPage?->form_profile_options, $locale) ?: __('site.contact.form.profile_options');
        $summaryItemsData = $summaryItems->isNotEmpty()
            ? $summaryItems->map(fn ($item): array => [
                'title' => data_get($item->title, $locale) ?: '',
                'body' => data_get($item->body, $locale) ?: '',
            ])
            : collect(__('site.contact.summary.items'));
    @endphp

    <section class="h-[220px] overflow-hidden bg-surface-dark md:h-[300px] lg:h-[400px]">
        <img
            src="{{ $heroImageUrl }}"
            alt="{{ data_get($contactPage?->image_alt, $locale) ?: __('site.contact.image_alt') }}"
            class="h-full w-full object-cover object-center"
        >
    </section>

    <section class="lg:px-[40px] xl:px-[65px] lg:[background:linear-gradient(to_right,var(--color-surface-secondary)_50%,var(--color-surface-dark)_50%)]">
        <div class="mx-auto w-full max-w-[1280px] lg:grid lg:grid-cols-2">
        <div class="min-w-0 bg-surface-secondary px-6 py-20 text-surface-dark md:px-12 lg:min-h-[1040px] lg:pl-0 lg:pr-[80px] lg:py-[150px]">
            <div class="flex w-full flex-col gap-[50px]">
                <p class="font-alt text-[16px] uppercase leading-none tracking-[0.15em]">
                    {{ data_get($contactPage?->info_eyebrow, $locale) ?: __('site.contact.info.eyebrow') }}
                </p>

                <h1 class="font-serif text-[56px] font-medium leading-[0.92] sm:text-[72px] xl:text-[95px] xl:leading-[0.95]">
                    {{ data_get($contactPage?->info_headline, $locale) ?: __('site.contact.info.headline') }}
                </h1>

                <div class="space-y-8 font-alt text-[18px] leading-[1.8] sm:text-[20px] lg:text-[25px] lg:leading-[2]">
                    @foreach ($infoParagraphs as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                <div class="border-y border-surface-dark/20 py-5 font-alt text-surface-dark">
                    <p class="text-[16px] uppercase leading-none tracking-[0.15em]">
                        {{ data_get($contactPage?->info_email_label, $locale) ?: __('site.contact.info.email_label') }}
                    </p>

                    <a href="mailto:{{ $contactEmail }}" class="mt-[10px] block text-[20px] leading-[1.5] lg:text-[25px]">
                        {{ $contactEmail }}
                    </a>
                </div>
            </div>
        </div>

        <div class="min-w-0 bg-surface-dark px-6 py-20 text-surface-tertiary md:px-12 lg:min-h-[1040px] lg:pl-[80px] lg:pr-0 lg:py-[150px]">
            <form
                method="POST"
                action="{{ $contactFormAction }}"
                class="flex w-full flex-col gap-20"
                aria-label="{{ data_get($contactPage?->form_eyebrow, $locale) ?: __('site.contact.form.eyebrow') }}"
                x-data="{ submitting: false }"
                x-on:submit="if (submitting) { $event.preventDefault(); return; } submitting = true"
                x-bind:aria-busy="submitting"
            >
                @csrf
                <input type="hidden" name="submission_token" value="{{ $submissionToken }}">

                <div class="flex flex-col gap-[50px]">
                    <p class="font-alt text-[16px] uppercase leading-none tracking-[0.15em]">
                        {{ data_get($contactPage?->form_eyebrow, $locale) ?: __('site.contact.form.eyebrow') }}
                    </p>

                    @if (session('contact_status'))
                        <p class="border border-accent-deep/60 px-4 py-3 font-alt text-[16px] uppercase leading-[1.4] tracking-[0.15em] text-accent-soft">
                            {{ session('contact_status') }}
                        </p>
                    @endif

                    @error('form')
                        <p class="border border-accent-deep/60 px-4 py-3 font-alt text-[16px] uppercase leading-[1.4] tracking-[0.15em] text-accent-soft">
                            {{ $message }}
                        </p>
                    @enderror

                    <div class="flex flex-col gap-[25px]">
                        <label class="flex flex-col gap-[10px] border-b border-surface-tertiary/35 pb-5 pt-2 font-alt">
                            <span class="text-[16px] uppercase leading-none tracking-[0.15em]">{{ data_get($contactPage?->form_full_name_label, $locale) ?: __('site.contact.form.full_name') }}</span>
                            <input type="text" name="name" value="{{ old('name') }}" placeholder="{{ data_get($contactPage?->form_full_name_placeholder, $locale) ?: __('site.contact.form.full_name_placeholder') }}" class="w-full bg-transparent text-[20px] leading-[1.5] text-surface-tertiary outline-none placeholder:text-surface-tertiary/30 lg:text-[25px]">
                            @error('name')
                                <span class="text-[14px] uppercase tracking-[0.15em] text-accent-soft">{{ $message }}</span>
                            @enderror
                        </label>

                        <label class="flex flex-col gap-[10px] border-b border-surface-tertiary/35 pb-5 pt-6 font-alt">
                            <span class="text-[16px] uppercase leading-none tracking-[0.15em]">{{ data_get($contactPage?->form_email_label, $locale) ?: __('site.contact.form.email') }}</span>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="{{ data_get($contactPage?->form_email_placeholder, $locale) ?: __('site.contact.form.email_placeholder') }}" class="w-full bg-transparent text-[20px] leading-[1.5] text-surface-tertiary outline-none placeholder:text-surface-tertiary/30 lg:text-[25px]">
                            @error('email')
                                <span class="text-[14px] uppercase tracking-[0.15em] text-accent-soft">{{ $message }}</span>
                            @enderror
                        </label>

                        <label class="flex flex-col gap-[10px] border-b border-surface-tertiary/35 pb-5 pt-6 font-alt">
                            <span class="text-[16px] uppercase leading-none tracking-[0.15em]">{{ data_get($contactPage?->form_company_label, $locale) ?: __('site.contact.form.company') }}</span>
                            <input type="text" name="company" value="{{ old('company') }}" placeholder="{{ data_get($contactPage?->form_company_placeholder, $locale) ?: __('site.contact.form.company_placeholder') }}" class="w-full bg-transparent text-[20px] leading-[1.5] text-surface-tertiary outline-none placeholder:text-surface-tertiary/30 lg:text-[25px]">
                            @error('company')
                                <span class="text-[14px] uppercase tracking-[0.15em] text-accent-soft">{{ $message }}</span>
                            @enderror
                        </label>

                        <label class="flex flex-col gap-[10px] border-b border-surface-tertiary/35 pb-5 pt-6 font-alt">
                            <span class="text-[16px] uppercase leading-none tracking-[0.15em]">{{ data_get($contactPage?->form_role_label, $locale) ?: __('site.contact.form.role') }}</span>
                            <div
                                x-data="{
                                    open: false,
                                    value: @js(old('role', '')),
                                    placeholder: @js(data_get($contactPage?->form_role_placeholder, $locale) ?: __('site.contact.form.role_placeholder')),
                                    get label() { return this.value || this.placeholder; }
                                }"
                                class="relative"
                                @click.outside="open = false"
                                @keydown.escape="open = false"
                            >
                                <input type="hidden" name="role" :value="value">
                                <button
                                    type="button"
                                    @click="open = !open"
                                    class="w-full text-left font-alt text-[20px] leading-[1.5] outline-none lg:text-[25px]"
                                >
                                    <span x-text="label" :class="value !== '' ? 'text-surface-tertiary' : 'text-surface-tertiary/70'"></span>
                                </button>
                                <div
                                    x-show="open"
                                    x-cloak
                                    class="absolute left-0 right-0 top-full z-50 mt-1 border border-surface-tertiary/20 bg-surface shadow-md"
                                >
                                    @foreach ($profileOptions as $option)
                                        <button
                                            type="button"
                                            @click="value = @js($option); open = false"
                                            class="block w-full px-5 py-3 text-left font-alt text-[18px] text-surface-dark hover:bg-accent-deep hover:text-surface lg:text-[20px]"
                                            :class="{ 'bg-accent-deep text-surface': value === @js($option) }"
                                        >{{ $option }}</button>
                                    @endforeach
                                </div>
                            </div>
                            @error('role')
                                <span class="text-[14px] uppercase tracking-[0.15em] text-accent-soft">{{ $message }}</span>
                            @enderror
                        </label>

                        <label class="flex flex-col gap-[10px] border-b border-surface-tertiary/35 pb-5 pt-6 font-alt">
                            <span class="text-[16px] uppercase leading-none tracking-[0.15em]">{{ data_get($contactPage?->form_project_details_label, $locale) ?: __('site.contact.form.project_details') }}</span>
                            <textarea name="project_details" rows="3" placeholder="{{ data_get($contactPage?->form_project_details_placeholder, $locale) ?: __('site.contact.form.project_placeholder') }}" class="w-full resize-none bg-transparent text-[20px] leading-[1.5] text-surface-tertiary outline-none placeholder:text-surface-tertiary/30 lg:text-[25px]">{{ old('project_details') }}</textarea>
                            @error('project_details')
                                <span class="text-[14px] uppercase tracking-[0.15em] text-accent-soft">{{ $message }}</span>
                            @enderror
                        </label>
                    </div>
                </div>

                <div class="flex flex-col gap-10 font-alt text-[16px] uppercase tracking-[0.15em]">
                    <button
                        type="submit"
                        class="group inline-flex w-fit cursor-pointer items-center text-left leading-none underline underline-offset-4 transition-colors hover:text-accent-soft focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent-soft disabled:cursor-not-allowed disabled:opacity-60"
                        x-bind:disabled="submitting"
                    >
                        <span x-show="!submitting">{{ \Illuminate\Support\Str::upper(data_get($contactPage?->form_submit_label, $locale) ?: __('site.contact.form.submit')) }} &rarr;</span>
                        <span x-show="submitting" class="inline-flex items-center gap-3">
                            <span class="h-4 w-4 animate-spin rounded-full border border-current border-t-transparent" aria-hidden="true"></span>
                            <span>{{ __('site.contact.form.submitting') }}</span>
                        </span>
                    </button>

                    <p class="max-w-[560px] leading-[1.4] text-surface-tertiary/50">
                        {{ data_get($contactPage?->form_note, $locale) ?: __('site.contact.form.note') }}
                    </p>
                </div>
            </form>
        </div>
        </div>
    </section>

    <section class="bg-surface px-6 py-20 text-surface-dark md:px-12 lg:px-[65px] lg:py-[150px]">
        <div class="mx-auto grid w-full max-w-[1280px] gap-12 lg:grid-cols-3 lg:gap-0">
            @foreach ($summaryItemsData as $item)
                <article class="flex flex-col gap-8 lg:min-h-[133px] lg:px-[50px] {{ ! $loop->first ? 'lg:border-l lg:border-surface-dark/20' : '' }}">
                    <h2 class="font-serif text-[34px] font-semibold italic leading-[1.12] lg:text-[40px]">
                        {{ $item['title'] }}
                    </h2>

                    <p class="font-alt text-[18px] leading-[1.5] lg:text-[20px]">
                        {{ $item['body'] }}
                    </p>
                </article>
            @endforeach
        </div>
    </section>
</x-layouts.site>
