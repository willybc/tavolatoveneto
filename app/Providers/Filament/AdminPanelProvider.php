<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->colors([
                'primary' => Color::Amber,
            ])
            ->navigationGroups([
                NavigationGroup::make('Header')->collapsed(),
                NavigationGroup::make('Hero')->collapsed(),
                NavigationGroup::make('Collections')->collapsed(),
                NavigationGroup::make('Finish')->collapsed(),
                NavigationGroup::make('Materials')->collapsed(),
                NavigationGroup::make('Applications')->collapsed(),
                NavigationGroup::make('Phrases')->collapsed(),
                NavigationGroup::make('For Who')->collapsed(),
                NavigationGroup::make('Gallery')->collapsed(),
                NavigationGroup::make('Trade Access')->collapsed(),
                NavigationGroup::make('Footer')->collapsed(),
                NavigationGroup::make('Settings')->collapsed(),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn (): HtmlString => new HtmlString(<<<'HTML'
                    <script>
                        function syncActiveNavigationGroup() {
                            const sidebar = window.Alpine?.store('sidebar');
                            if (!sidebar) return;

                            const activeGroup = document.querySelector('.fi-sidebar-group.fi-active');
                            if (!activeGroup) return;

                            const activeLabel = activeGroup.dataset.groupLabel;

                            document.querySelectorAll('.fi-sidebar-group[data-group-label]').forEach((group) => {
                                const label = group.dataset.groupLabel;
                                if (!label) return;
                                const isActive = label === activeLabel;
                                const isCollapsed = sidebar.groupIsCollapsed(label);

                                if (isActive && isCollapsed) {
                                    sidebar.toggleCollapsedGroup(label);
                                } else if (!isActive && !isCollapsed) {
                                    sidebar.toggleCollapsedGroup(label);
                                }
                            });
                        }
                        document.addEventListener('alpine:initialized', syncActiveNavigationGroup);
                        document.addEventListener('livewire:navigated', () => requestAnimationFrame(syncActiveNavigationGroup));
                    </script>
                HTML),
            );
    }
}
