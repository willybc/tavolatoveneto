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
use App\Support\SeoLocaleUrls;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class RequestSamplesController extends Controller
{
    public function __invoke(): View
    {
        $locale = app()->getLocale();
        $siteSettings = SiteSetting::query()->first();
        $contactPage = ContactPage::query()->where('is_visible', true)->first();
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

        $seoUrls = SeoLocaleUrls::forRoute('request-samples');

        return view('pages.request-samples', [
            'title' => __('site.request_samples.meta.title'),
            'description' => __('site.request_samples.meta.description'),
            'canonical' => $seoUrls['canonical'],
            'alternates' => $seoUrls['alternates'],
            'xDefault' => $seoUrls['xDefault'],
            'ogImage' => PublicImage::url($siteSettings?->og_image, 'images/og/OA 1200x630_01.png'),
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
            'type' => 'samples',
            'locale' => app()->getLocale(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        if (config('contact.inquiries.mail.enabled') && filled(config('contact.inquiries.mail.to'))) {
            Mail::to(config('contact.inquiries.mail.to'))
                ->send(new ContactInquiryReceived($contactInquiry));
        }

        return back()->with('samples_status', __('site.request_samples.form.success'));
    }
}
