<?php

use App\Http\Controllers\Public\AboutController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\SeoController;
use App\Http\Controllers\Public\TradeController;
use Illuminate\Support\Facades\Route;

Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');

Route::middleware('locale')->group(function () {
    Route::get('/', HomeController::class)->name('home');
    Route::get('/about-us', AboutController::class)->name('about');
    Route::get('/trade', TradeController::class)->name('trade');

    Route::get('/{locale}/about-us', AboutController::class)
        ->whereIn('locale', config('app.supported_locales'))
        ->name('localized.about');

    Route::get('/{locale}/trade', TradeController::class)
        ->whereIn('locale', config('app.supported_locales'))
        ->name('localized.trade');

    Route::get('/{locale}', HomeController::class)
        ->whereIn('locale', config('app.supported_locales'))
        ->name('localized.home');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
