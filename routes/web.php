<?php

use App\Http\Controllers\Public\HomeController;
use Illuminate\Support\Facades\Route;

Route::middleware('locale')->group(function () {
    Route::get('/', HomeController::class)->name('home');

    Route::get('/{locale}', HomeController::class)
        ->whereIn('locale', config('app.supported_locales'))
        ->name('localized.home');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
