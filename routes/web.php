<?php

use App\Http\Controllers\Public\AboutController;
use App\Http\Controllers\Public\CollectionController;
use App\Http\Controllers\Public\CollectionShowController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\RequestSamplesController;
use App\Http\Controllers\Public\SeoController;
use App\Http\Controllers\Public\TradeController;
use Illuminate\Support\Facades\Route;

Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');

Route::middleware('locale')->group(function () {
    Route::get('/', HomeController::class)->name('home');
    Route::get('/collections', CollectionController::class)->name('collections');
    Route::get('/collections/{collection:slug}', CollectionShowController::class)->name('collections.show');
    Route::get('/about-us', AboutController::class)->name('about');
    Route::get('/trade', TradeController::class)->name('trade');
    Route::get('/contact', ContactController::class)->name('contact');
    Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
    Route::get('/request-samples', RequestSamplesController::class)->name('request-samples');
    Route::post('/request-samples', [RequestSamplesController::class, 'store'])->name('request-samples.store');

    Route::get('/locale/{locale}', function (string $locale) {
        if (! in_array($locale, config('app.supported_locales'), true)) {
            abort(404);
        }

        return redirect()->back(302, [], route('home'))->withCookie(
            cookie()->forever('locale', $locale)
        );
    })->whereIn('locale', config('app.supported_locales'))->name('locale.set');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
