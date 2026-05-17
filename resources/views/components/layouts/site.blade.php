@props([
    'title' => config('app.name', 'Tavolato Veneto'),
    'description' => null,
    'canonical' => null,
    'alternates' => [],
    'xDefault' => null,
    'ogImage' => null,
    'siteSettings' => null,
    'headerLinks' => null,
    'homeFooterLinks' => null,
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="application-name" content="{{ config('app.name') }}">
        <meta name="robots" content="index, follow">

        <title>{{ $title }}</title>
        @if ($description)
            <meta name="description" content="{{ $description }}">
        @endif

        @if ($canonical)
            <link rel="canonical" href="{{ $canonical }}">
        @endif

        @foreach ($alternates as $locale => $url)
            <link rel="alternate" hreflang="{{ $locale }}" href="{{ $url }}">
        @endforeach

        @if ($xDefault)
            <link rel="alternate" hreflang="x-default" href="{{ $xDefault }}">
        @endif

        <meta property="og:site_name" content="{{ config('app.name') }}">
        <meta property="og:type" content="website">
        <meta property="og:title" content="{{ $title }}">
        @if ($description)
            <meta property="og:description" content="{{ $description }}">
        @endif
        @if ($canonical)
            <meta property="og:url" content="{{ $canonical }}">
        @endif
        @if ($ogImage)
            <meta property="og:image" content="{{ $ogImage }}">
        @endif
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $title }}">
        @if ($description)
            <meta name="twitter:description" content="{{ $description }}">
        @endif
        @if ($ogImage)
            <meta name="twitter:image" content="{{ $ogImage }}">
        @endif

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
        <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        <link rel="icon" type="image/png" sizes="192x192" href="/android-chrome-192x192.png">
        <link rel="icon" type="image/png" sizes="512x512" href="/android-chrome-512x512.png">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-surface-dark text-text-primary antialiased">
        <x-site.header :site-settings="$siteSettings" :header-links="$headerLinks ?? collect()" />

        <main>
            {{ $slot }}
        </main>

        <x-site.footer :site-settings="$siteSettings" :home-footer-links="$homeFooterLinks ?? collect()" :locale="app()->getLocale()" />
    </body>
</html>
