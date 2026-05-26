<?php

namespace App\Providers;

use App\Mail\Transport\PhpNativeTransport;
use App\Models\Collection;
use Carbon\CarbonImmutable;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->configureViewComposers();
        $this->configureMailTransports();
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        FileUpload::configureUsing(fn (FileUpload $upload) => $upload->preserveFilenames());

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }

    protected function configureMailTransports(): void
    {
        Mail::extend('phpnative', fn () => new PhpNativeTransport());
    }

    /**
     * Configure shared data for public Blade components.
     */
    protected function configureViewComposers(): void
    {
        View::composer('components.site.footer', function ($view): void {
            $view->with('footerCollections', Collection::query()
                ->where('is_visible', true)
                ->where('show_in_footer', true)
                ->orderBy('footer_sort_order')
                ->orderBy('sort_order')
                ->limit(6)
                ->get());
        });
    }
}
