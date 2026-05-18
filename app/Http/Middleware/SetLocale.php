<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $fallback = config('app.fallback_locale', 'en');
        $locale = $request->query('locale', $request->cookie('locale', $fallback));

        if (! in_array($locale, config('app.supported_locales'), true)) {
            $locale = $fallback;
        }

        App::setLocale($locale);

        return $next($request);
    }
}
