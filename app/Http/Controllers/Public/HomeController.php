<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $defaultLocale = config('app.locale');
        $locale = app()->getLocale();

        $alternateUrls = collect(config('app.supported_locales'))
            ->mapWithKeys(fn (string $supportedLocale): array => [
                $supportedLocale => $supportedLocale === $defaultLocale
                    ? url('/')
                    : route('localized.home', ['locale' => $supportedLocale]),
            ])
            ->all();

        return view('pages.home', [
            'title' => __('site.meta.title'),
            'description' => __('site.meta.description'),
            'canonical' => $alternateUrls[$locale],
            'alternates' => $alternateUrls,
            'xDefault' => $alternateUrls[$defaultLocale],
            'ogImage' => asset('images/home/hero.png'),
        ]);
    }
}
