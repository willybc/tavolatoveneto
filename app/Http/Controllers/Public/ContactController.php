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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function __invoke(): View
    {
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

        $seoUrls = SeoLocaleUrls::forRoute('contact');
        $submissionToken = (string) Str::uuid();

        request()->session()->put('contact_submission_token', $submissionToken);

        return view('pages.contact', [
            'title' => data_get($contactPage?->meta_title, $locale) ?: __('site.contact.meta.title'),
            'description' => data_get($contactPage?->meta_description, $locale) ?: __('site.contact.meta.description'),
            'canonical' => $seoUrls['canonical'],
            'alternates' => $seoUrls['alternates'],
            'xDefault' => $seoUrls['xDefault'],
            'ogImage' => PublicImage::url($siteSettings?->og_image, 'images/og/OA 1200x630_01.png'),
            'siteSettings' => $siteSettings,
            'headerLinks' => $headerLinks,
            'homeFooterLinks' => $homeFooterLinks,
            'contactPage' => $contactPage,
            'summaryItems' => $summaryItems,
            'submissionToken' => $submissionToken,
        ]);
    }

    public function store(StoreContactInquiryRequest $request): RedirectResponse
    {
        if ($response = $this->guardAgainstDuplicateSubmission($request)) {
            return $response;
        }

        $siteSettings = SiteSetting::query()->first();
        $submissionToken = (string) $request->string('submission_token');

        $contactInquiry = ContactInquiry::query()->create([
            ...$request->validated(),
            'type' => 'general',
            'locale' => app()->getLocale(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        if ($siteSettings?->shouldSendInquiryNotifications()) {
            Mail::to($siteSettings->inquiry_mail_to)
                ->send(new ContactInquiryReceived($contactInquiry));
        }

        $request->session()->forget('contact_submission_token');
        $request->session()->put('contact_last_submission_token', $submissionToken);

        return back()->with('contact_status', __('site.contact.form.success'));
    }

    private function guardAgainstDuplicateSubmission(Request $request): ?RedirectResponse
    {
        $submissionToken = (string) $request->string('submission_token');
        $expectedToken = (string) $request->session()->get('contact_submission_token');
        $lastSubmissionToken = (string) $request->session()->get('contact_last_submission_token');

        if ($submissionToken !== '' && $submissionToken === $lastSubmissionToken) {
            return back()->with('contact_status', __('site.contact.form.success'));
        }

        if ($submissionToken === '' || $expectedToken === '' || ! hash_equals($expectedToken, $submissionToken)) {
            return back()
                ->withErrors(['form' => __('site.contact.form.duplicate_submission')])
                ->withInput();
        }

        return null;
    }
}
