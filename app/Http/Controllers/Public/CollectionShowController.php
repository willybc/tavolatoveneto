<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Collection;
use App\Models\CollectionPage;
use App\Models\HeaderLink;
use App\Models\HomeFooterLink;
use App\Models\SiteSetting;
use App\Support\PublicImage;
use App\Support\SeoLocaleUrls;
use Illuminate\View\View;

class CollectionShowController extends Controller
{
    public function __invoke(Collection $collection): View
    {
        abort_if(! $collection->is_visible, 404);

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
        $collection->load([
            'specifications' => fn ($query) => $query->where('is_visible', true),
            'galleryItems' => fn ($query) => $query->where('is_visible', true),
            'finishes' => fn ($query) => $query->where('is_visible', true),
            'faqItems' => fn ($query) => $query->where('is_visible', true)->orderBy('sort_order'),
        ]);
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

        $seoUrls = SeoLocaleUrls::forRoute('collections.show', ['collection' => $collection]);

        return view('pages.collections.show', [
            'title' => data_get($collection->title, $locale).' | Tavolato Veneto',
            'description' => data_get($collection->description, $locale),
            'canonical' => $seoUrls['canonical'],
            'alternates' => $seoUrls['alternates'],
            'xDefault' => $seoUrls['xDefault'],
            'ogImage' => PublicImage::url($collection->hero_image_path, $collection->image_path),
            'siteSettings' => $siteSettings,
            'headerLinks' => $headerLinks,
            'homeFooterLinks' => $homeFooterLinks,
            'collectionPage' => $collectionPage,
            'collections' => $collections,
            'collection' => $collection,
        ]);
    }
}
