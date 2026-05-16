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

    Route::get('/{locale}/collections', CollectionController::class)
        ->whereIn('locale', config('app.supported_locales'))
        ->name('localized.collections');
    Route::get('/{locale}/collections/{collection:slug}', CollectionShowController::class)
        ->whereIn('locale', config('app.supported_locales'))
        ->name('localized.collections.show');

    Route::get('/{locale}/about-us', AboutController::class)
        ->whereIn('locale', config('app.supported_locales'))
        ->name('localized.about');

    Route::get('/{locale}/trade', TradeController::class)
        ->whereIn('locale', config('app.supported_locales'))
        ->name('localized.trade');

    Route::get('/{locale}/contact', ContactController::class)
        ->whereIn('locale', config('app.supported_locales'))
        ->name('localized.contact');
    Route::post('/{locale}/contact', [ContactController::class, 'store'])
        ->whereIn('locale', config('app.supported_locales'))
        ->name('localized.contact.store');

    Route::get('/{locale}/request-samples', RequestSamplesController::class)
        ->whereIn('locale', config('app.supported_locales'))
        ->name('localized.request-samples');
    Route::post('/{locale}/request-samples', [RequestSamplesController::class, 'store'])
        ->whereIn('locale', config('app.supported_locales'))
        ->name('localized.request-samples.store');

    Route::get('/{locale}', HomeController::class)
        ->whereIn('locale', config('app.supported_locales'))
        ->name('localized.home');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
