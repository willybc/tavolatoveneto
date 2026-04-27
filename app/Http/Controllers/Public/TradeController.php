<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\HeaderLink;
use App\Models\HomeFooterLink;
use App\Models\SiteSetting;
use App\Models\TradeAccess;
use App\Models\TradeClosing;
use App\Models\TradeClosingLink;
use App\Models\TradeHero;
use App\Models\TradeHowItWorks;
use App\Models\TradeHowItWorksItem;
use App\Models\TradeOfferItem;
use App\Support\PublicImage;
use App\Models\TradeStory;
use App\Models\TradeStoryParagraph;
use App\Models\TradeSystem;
use App\Models\TradeSystemItem;
use Illuminate\View\View;

class TradeController extends Controller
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
        $tradeHero = TradeHero::query()->where('is_visible', true)->first();
        $tradeStory = TradeStory::query()->where('is_visible', true)->first();
        $tradeStoryParagraphs = TradeStoryParagraph::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get();
        $tradeSystem = TradeSystem::query()->where('is_visible', true)->first();
        $tradeSystemItems = TradeSystemItem::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get();
        $tradeAccess = TradeAccess::query()->where('is_visible', true)->first();
        $tradeOfferItems = TradeOfferItem::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get();
        $tradeHowItWorks = TradeHowItWorks::query()->where('is_visible', true)->first();
        $tradeHowItWorksItems = TradeHowItWorksItem::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get();
        $tradeClosing = TradeClosing::query()->where('is_visible', true)->first();
        $tradeClosingLinks = TradeClosingLink::query()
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
                    ? route('trade')
                    : route('localized.trade', ['locale' => $supportedLocale]),
            ])
            ->all();

        return view('pages.trade', [
            'title' => __('site.trade.meta.title'),
            'description' => __('site.trade.meta.description'),
            'canonical' => $alternateUrls[$locale],
            'alternates' => $alternateUrls,
            'xDefault' => $alternateUrls[$defaultLocale],
            'ogImage' => PublicImage::url($siteSettings?->og_image, 'images/home/hero.png'),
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
