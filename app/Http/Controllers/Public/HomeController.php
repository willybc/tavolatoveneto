<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Collection;
use App\Models\HeaderLink;
use App\Models\HomeApplication;
use App\Models\HomeApplicationItem;
use App\Models\HomeCollection;
use App\Models\HomeFinish;
use App\Models\HomeFooterLink;
use App\Models\HomeForWho;
use App\Models\HomeForWhoItem;
use App\Models\HomeGalleryItem;
use App\Models\HomeHero;
use App\Models\HomeMaterial;
use App\Models\HomeMaterialItem;
use App\Models\HomePhrase;
use App\Models\HomeTradeAccess;
use App\Models\SiteSetting;
use App\Support\PublicImage;
use Illuminate\View\View;

class HomeController extends Controller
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
        $homeHero = HomeHero::query()
            ->where('is_visible', true)
            ->first();
        $homeCollection = HomeCollection::query()->first();
        $homeCollectionItems = Collection::query()
            ->where('is_visible', true)
            ->where('show_on_home', true)
            ->orderBy('home_sort_order')
            ->orderBy('sort_order')
            ->limit(3)
            ->get();
        $homeFinish = HomeFinish::query()->first();
        $homeMaterial = HomeMaterial::query()->first();
        $homeMaterialItems = HomeMaterialItem::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get();
        $homeApplication = HomeApplication::query()->first();
        $homeApplicationItems = HomeApplicationItem::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get();
        $homePhrases = HomePhrase::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get()
            ->keyBy('placement');
        $homeForWho = HomeForWho::query()->first();
        $homeForWhoItems = HomeForWhoItem::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get();
        $homeGalleryItems = HomeGalleryItem::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get();
        $homeTradeAccess = HomeTradeAccess::query()->first();
        $homeFooterLinks = HomeFooterLink::query()
            ->where('is_visible', true)
            ->orderBy('section')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('section');

        $alternateUrls = collect(config('app.supported_locales'))
            ->mapWithKeys(fn (string $supportedLocale): array => [
                $supportedLocale => $supportedLocale === $defaultLocale
                    ? url('/')
                    : route('localized.home', ['locale' => $supportedLocale]),
            ])
            ->all();

        return view('pages.home', [
            'title' => data_get($siteSettings?->seo_title, $locale) ?: __('site.meta.title'),
            'description' => data_get($siteSettings?->seo_description, $locale) ?: __('site.meta.description'),
            'canonical' => $alternateUrls[$locale],
            'alternates' => $alternateUrls,
            'xDefault' => $alternateUrls[$defaultLocale],
            'ogImage' => PublicImage::url($siteSettings?->og_image, 'images/home/hero.png'),
            'siteSettings' => $siteSettings,
            'headerLinks' => $headerLinks,
            'homeHero' => $homeHero,
            'homeCollection' => $homeCollection,
            'homeCollectionItems' => $homeCollectionItems,
            'homeFinish' => $homeFinish,
            'homeMaterial' => $homeMaterial,
            'homeMaterialItems' => $homeMaterialItems,
            'homeApplication' => $homeApplication,
            'homeApplicationItems' => $homeApplicationItems,
            'homePhrases' => $homePhrases,
            'homeForWho' => $homeForWho,
            'homeForWhoItems' => $homeForWhoItems,
            'homeGalleryItems' => $homeGalleryItems,
            'homeTradeAccess' => $homeTradeAccess,
            'homeFooterLinks' => $homeFooterLinks,
        ]);
    }
}
