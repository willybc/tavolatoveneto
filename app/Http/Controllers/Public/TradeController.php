<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\HeaderLink;
use App\Models\HomeFooterLink;
use App\Models\SiteSetting;
use App\Models\TradeAccess;
use App\Models\TradeClosing;
use App\Models\TradeHero;
use App\Models\TradeHowItWorks;
use App\Models\TradeOfferItem;
use App\Models\TradeStory;
use App\Models\TradeSystem;
use App\Support\PublicImage;
use App\Support\SeoLocaleUrls;
use Illuminate\View\View;

class TradeController extends Controller
{
    public function __invoke(): View
    {
        $locale = app()->getLocale();
        $siteSettings = SiteSetting::query()->first();
        $headerLinks = HeaderLink::query()
            ->where('is_visible', true)
            ->orderBy('position')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('position');
        $tradeHero = TradeHero::query()->where('is_visible', true)->first();
        $tradeStory = TradeStory::query()->where('is_visible', true)->first();
        $tradeStoryParagraphs = $tradeStory?->paragraphs()
            ->where('is_visible', true)
            ->get() ?? collect();
        $tradeSystem = TradeSystem::query()->where('is_visible', true)->first();
        $tradeSystemItems = $tradeSystem?->items()
            ->where('is_visible', true)
            ->get() ?? collect();
        $tradeAccess = TradeAccess::query()->where('is_visible', true)->first();
        $tradeOfferItems = TradeOfferItem::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get();
        $tradeHowItWorks = TradeHowItWorks::query()->where('is_visible', true)->first();
        $tradeHowItWorksItems = $tradeHowItWorks?->items()
            ->where('is_visible', true)
            ->get() ?? collect();
        $tradeClosing = TradeClosing::query()->where('is_visible', true)->first();
        $tradeClosingLinks = $tradeClosing?->links()
            ->where('is_visible', true)
            ->get() ?? collect();
        $homeFooterLinks = HomeFooterLink::query()
            ->where('is_visible', true)
            ->orderBy('section')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('section');

        $seoUrls = SeoLocaleUrls::forRoute('trade');

        return view('pages.trade', [
            'title' => __('site.trade.meta.title'),
            'description' => __('site.trade.meta.description'),
            'canonical' => $seoUrls['canonical'],
            'alternates' => $seoUrls['alternates'],
            'xDefault' => $seoUrls['xDefault'],
            'ogImage' => PublicImage::url($siteSettings?->og_image, 'images/og/OA 1200x630_03.png'),
            'siteSettings' => $siteSettings,
            'headerLinks' => $headerLinks,
            'tradeHero' => $tradeHero,
            'tradeStory' => $tradeStory,
            'tradeStoryParagraphs' => $tradeStoryParagraphs,
            'tradeSystem' => $tradeSystem,
            'tradeSystemItems' => $tradeSystemItems,
            'tradeAccess' => $tradeAccess,
            'tradeOfferItems' => $tradeOfferItems,
            'tradeHowItWorks' => $tradeHowItWorks,
            'tradeHowItWorksItems' => $tradeHowItWorksItems,
            'tradeClosing' => $tradeClosing,
            'tradeClosingLinks' => $tradeClosingLinks,
            'homeFooterLinks' => $homeFooterLinks,
        ]);
    }
}
