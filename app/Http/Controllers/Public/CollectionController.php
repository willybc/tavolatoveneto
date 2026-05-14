<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Collection;
use App\Models\CollectionPage;
use App\Models\CollectionSpecificationItem;
use App\Models\HeaderLink;
use App\Models\HomeFooterLink;
use App\Models\SiteSetting;
use App\Support\PublicImage;
use Illuminate\View\View;

class CollectionController extends Controller
{
    public function __invoke(): View
    {
        $defaultLocale = config('app.locale');
        $locale = app()->getLocale();
        $siteSettings = SiteSetting::query()->first();
        $collectionPage = CollectionPage::query()
            ->where('is_visible', true)
            ->first();

        abort_if(! $collectionPage, 404);

        $collections = Collection::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get();
        $collectionSpecificationItems = CollectionSpecificationItem::query()
            ->whereBelongsTo($collectionPage, 'page')
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get();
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
                    ? route('collections')
                    : route('localized.collections', ['locale' => $supportedLocale]),
            ])
            ->all();

        return view('pages.collections', [
            'title' => data_get($collectionPage->meta_title, $locale),
            'description' => data_get($collectionPage->meta_description, $locale),
            'canonical' => $alternateUrls[$locale],
            'alternates' => $alternateUrls,
            'xDefault' => $alternateUrls[$defaultLocale],
            'ogImage' => PublicImage::url($siteSettings?->og_image, 'images/collections/hero.png'),
            'siteSettings' => $siteSettings,
            'headerLinks' => $headerLinks,
            'homeFooterLinks' => $homeFooterLinks,
            'collectionPage' => $collectionPage,
            'collections' => $collections,
            'collectionSpecificationItems' => $collectionSpecificationItems,
        ]);
    }
}
