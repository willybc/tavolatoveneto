<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\AboutCertification;
use App\Models\AboutCertificationItem;
use App\Models\AboutHero;
use App\Models\AboutProcess;
use App\Models\AboutProcessItem;
use App\Models\AboutQuote;
use App\Models\AboutStory;
use App\Models\AboutStoryParagraph;
use App\Models\AboutSystem;
use App\Models\AboutSystemItem;
use App\Models\HeaderLink;
use App\Models\HomeFooterLink;
use App\Models\SiteSetting;
use App\Support\PublicImage;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function __invoke(): View
    {
        $defaultLocale = config('app.locale');
        $locale = app()->getLocale();
        $siteSettings = SiteSetting::query()->first();
        $headerLinks = HeaderLink::query()
            ->where('is_visible', true)
            ->orderBy('position')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('position');
        $aboutHero = AboutHero::query()->where('is_visible', true)->first();
        $aboutStory = AboutStory::query()->where('is_visible', true)->first();
        $aboutStoryParagraphs = AboutStoryParagraph::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get();
        $aboutQuote = AboutQuote::query()->where('is_visible', true)->first();
        $aboutSystem = AboutSystem::query()->where('is_visible', true)->first();
        $aboutSystemItems = AboutSystemItem::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get();
        $aboutProcess = AboutProcess::query()->where('is_visible', true)->first();
        $aboutProcessItems = AboutProcessItem::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get();
        $aboutCertification = AboutCertification::query()->where('is_visible', true)->first();
        $aboutCertificationItems = AboutCertificationItem::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get();
        $homeFooterLinks = HomeFooterLink::query()
            ->where('is_visible', true)
            ->orderBy('section')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('section');

        $alternateUrls = collect(config('app.supported_locales'))
            ->mapWithKeys(fn (string $supportedLocale): array => [
                $supportedLocale => $supportedLocale === $defaultLocale
                    ? route('about')
                    : route('localized.about', ['locale' => $supportedLocale]),
            ])
            ->all();

        return view('pages.about', [
            'title' => __('site.about.meta.title'),
            'description' => __('site.about.meta.description'),
            'canonical' => $alternateUrls[$locale],
            'alternates' => $alternateUrls,
            'xDefault' => $alternateUrls[$defaultLocale],
            'ogImage' => PublicImage::url($siteSettings?->og_image, 'images/home/hero.png'),
            'siteSettings' => $siteSettings,
            'headerLinks' => $headerLinks,
            'aboutHero' => $aboutHero,
            'aboutStory' => $aboutStory,
            'aboutStoryParagraphs' => $aboutStoryParagraphs,
            'aboutQuote' => $aboutQuote,
            'aboutSystem' => $aboutSystem,
            'aboutSystemItems' => $aboutSystemItems,
            'aboutProcess' => $aboutProcess,
            'aboutProcessItems' => $aboutProcessItems,
            'aboutCertification' => $aboutCertification,
            'aboutCertificationItems' => $aboutCertificationItems,
            'homeFooterLinks' => $homeFooterLinks,
        ]);
    }
}
