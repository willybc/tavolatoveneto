<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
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
        return response()
            ->view('seo.sitemap', [
                'urls' => [
                    [
                        'loc' => route('home'),
                        'alternates' => $this->alternateUrls(),
                        'lastmod' => now()->toAtomString(),
                        'changefreq' => 'weekly',
                        'priority' => '1.0',
                    ],
                ],
                'xDefault' => route('home'),
            ])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    /**
     * @return array<string, string>
     */
    private function alternateUrls(): array
    {
        $defaultLocale = config('app.locale');

        return collect(config('app.supported_locales'))
            ->mapWithKeys(fn (string $locale): array => [
                $locale => $locale === $defaultLocale
                    ? route('home')
                    : route('localized.home', ['locale' => $locale]),
            ])
            ->all();
    }
}
