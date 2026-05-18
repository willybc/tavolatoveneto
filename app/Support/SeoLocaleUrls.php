<?php

namespace App\Support;

class SeoLocaleUrls
{
    /**
     * @param  array<string, mixed>  $parameters
     * @return array{canonical: string, alternates: array<string, string>, xDefault: string}
     */
    public static function forRoute(string $routeName, array $parameters = [], ?string $locale = null): array
    {
        $currentLocale = $locale ?? app()->getLocale();
        $fallbackLocale = config('app.fallback_locale', 'en');
        $alternates = collect(config('app.supported_locales', [$fallbackLocale]))
            ->mapWithKeys(fn (string $supportedLocale): array => [
                $supportedLocale => static::localizedRoute($routeName, $parameters, $supportedLocale),
            ])
            ->all();

        return [
            'canonical' => static::localizedRoute($routeName, $parameters, $currentLocale),
            'alternates' => $alternates,
            'xDefault' => static::localizedRoute($routeName, $parameters, $fallbackLocale),
        ];
    }

    /**
     * @param  array<string, mixed>  $parameters
     */
    public static function localizedRoute(string $routeName, array $parameters, string $locale): string
    {
        $fallbackLocale = config('app.fallback_locale', 'en');
        $routeParameters = $parameters;

        if ($locale !== $fallbackLocale) {
            $routeParameters['locale'] = $locale;
        }

        return route($routeName, $routeParameters);
    }
}
