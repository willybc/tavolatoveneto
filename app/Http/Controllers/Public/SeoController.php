<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Collection;
use App\Support\SeoLocaleUrls;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function robots(): Response
    {
        $sitemapUrl = route('seo.sitemap');

        return response(
            "User-agent: *\nAllow: /\n\nSitemap: {$sitemapUrl}\n",
            200,
            ['Content-Type' => 'text/plain; charset=UTF-8'],
        );
    }

    public function sitemap(): Response
    {
        $now = now()->toAtomString();

        $staticUrls = [
            ['route' => 'home', 'parameters' => [], 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['route' => 'collections', 'parameters' => [], 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['route' => 'about', 'parameters' => [], 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['route' => 'trade', 'parameters' => [], 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['route' => 'contact', 'parameters' => [], 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['route' => 'request-samples', 'parameters' => [], 'changefreq' => 'monthly', 'priority' => '0.6'],
        ];

        $collectionUrls = Collection::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn (Collection $collection): array => [
                'route' => 'collections.show',
                'parameters' => ['collection' => $collection],
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ])
            ->all();

        $urls = collect(array_merge($staticUrls, $collectionUrls))
            ->map(function (array $url) use ($now): array {
                $seoUrls = SeoLocaleUrls::forRoute($url['route'], $url['parameters']);

                return [
                    'loc' => $seoUrls['xDefault'],
                    'alternates' => $seoUrls['alternates'],
                    'xDefault' => $seoUrls['xDefault'],
                    'lastmod' => $now,
                    'changefreq' => $url['changefreq'],
                    'priority' => $url['priority'],
                ];
            })
            ->all();

        return response()
            ->view('seo.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
