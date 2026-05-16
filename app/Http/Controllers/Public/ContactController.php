<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactInquiryRequest;
use App\Mail\ContactInquiryReceived;
use App\Models\ContactInquiry;
use App\Models\ContactPage;
use App\Models\HeaderLink;
use App\Models\HomeFooterLink;
use App\Models\SiteSetting;
use App\Support\PublicImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function __invoke(): View
    {
        $defaultLocale = config('app.locale');
        $locale = app()->getLocale();
        $siteSettings = SiteSetting::query()->first();
        $contactPage = ContactPage::query()
            ->where('is_visible', true)
            ->first();
        $summaryItems = $contactPage?->summaryItems()
            ->where('is_visible', true)
            ->get() ?? collect();
        $headerLinks = HeaderLink::query()
            ->where('is_visible', true)
            ->orderBy('position')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('position');
        $homeFooterLinks = HomeFooterLink::query()
            ->where('is_visible', true)
            ->orderBy('section')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('section');

        $alternateUrls = collect(config('app.supported_locales'))
            ->mapWithKeys(fn (string $supportedLocale): array => [
                $supportedLocale => $supportedLocale === $defaultLocale
                    ? route('contact')
                    : route('localized.contact', ['locale' => $supportedLocale]),
            ])
            ->all();

        return view('pages.contact', [
            'title' => data_get($contactPage?->meta_title, $locale) ?: __('site.contact.meta.title'),
            'description' => data_get($contactPage?->meta_description, $locale) ?: __('site.contact.meta.description'),
            'canonical' => $alternateUrls[$locale],
            'alternates' => $alternateUrls,
            'xDefault' => $alternateUrls[$defaultLocale],
            'ogImage' => PublicImage::url($siteSettings?->og_image, 'images/contact/hero.png'),
            'siteSettings' => $siteSettings,
            'headerLinks' => $headerLinks,
            'homeFooterLinks' => $homeFooterLinks,
            'contactPage' => $contactPage,
            'summaryItems' => $summaryItems,
        ]);
    }

    public function store(StoreContactInquiryRequest $request): RedirectResponse
    {
        $contactInquiry = ContactInquiry::query()->create([
            ...$request->validated(),
            'type' => 'general',
            'locale' => app()->getLocale(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        if (config('contact.inquiries.mail.enabled') && filled(config('contact.inquiries.mail.to'))) {
            Mail::to(config('contact.inquiries.mail.to'))
                ->send(new ContactInquiryReceived($contactInquiry));
        }

        return back()->with('contact_status', __('site.contact.form.success'));
    }
}
