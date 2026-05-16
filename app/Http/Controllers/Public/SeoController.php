<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Collection;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function robots(): Response
    {
        $sitemapUrl = url('/sitemap.xml');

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
            ['loc' => route('home'), 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => route('collections'), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('about'), 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('trade'), 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('contact'), 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => route('request-samples'), 'changefreq' => 'monthly', 'priority' => '0.6'],
        ];

        $collectionUrls = Collection::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn (Collection $collection): array => [
                'loc' => route('collections.show', ['collection' => $collection]),
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ])
            ->all();

        $urls = collect(array_merge($staticUrls, $collectionUrls))
            ->map(fn (array $url): array => array_merge($url, [
                'alternates' => [],
                'lastmod' => $now,
            ]))
            ->all();

        return response()
            ->view('seo.sitemap', ['urls' => $urls, 'xDefault' => null])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
