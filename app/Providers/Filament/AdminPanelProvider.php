<?php

namespace App\Providers\Filament;

use Filament\FontProviders\GoogleFontProvider;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Rupadana\ApiService\ApiServicePlugin;
use Illuminate\Support\Facades\Blade;
use lockscreen\FilamentLockscreen\Lockscreen;
use lockscreen\FilamentLockscreen\Http\Middleware\Locker;
use lockscreen\FilamentLockscreen\Http\Middleware\LockerTimer;

class AdminPanelProvider extends PanelProvider
{
    /**
     * @param  \Filament\Panel  $panel
     * @return \Filament\Panel
     */
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->font('Plus Jakarta Sans')
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName('Optimal Admin Panel')
            ->brandLogo(asset('logo.png'))
            ->brandLogoHeight('4rem')
            ->favicon(asset('favicon.ico'))
            ->sidebarCollapsibleOnDesktop(true)
            ->collapsedSidebarWidth('64px')
            ->sidebarWidth('300px')
            ->font('Inter', provider: GoogleFontProvider::class)
            ->maxContentWidth(Width::Full)
            ->colors([
                'primary' => Color::Fuchsia,
                'secondary' => Color::Yellow,
                'success' => Color::Green,
                'warning' => Color::Orange,
                'danger' => Color::Red,
                'info' => Color::Blue,
                'muted' => Color::Gray,
            ])
            ->discoverClusters(in: app_path('Filament/Clusters'), for: 'App\Filament\Clusters')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->pages([
                \App\Filament\Pages\InvoicePage::class,
            ])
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
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                Locker::class,
            ])
            ->viteTheme('resources/css/app.css')
            ->plugins([
                ApiServicePlugin::make(),
                Lockscreen::make()
                ->usingCustomTableColumns('email', 'password') // Use custom table columns. Default:  email, password.
                ->enableRateLimit() // Enable rate limit for the lockscreen. Default: Enable, 5 attempts in 1 minute.
                ->setUrl('/admin/login') // Customize the lockscreen url.
                ->enableIdleTimeout() // Enable auto lock during idle time. Default: Enable, 30 minutes.
               ->disableDisplayName() // Display the name of the user based on the attribute supplied. Default: name
               ->icon('heroicon-o-lock-closed') // Customize the icon of the lockscreen.
               ->enablePlugin() // Enable the plugin.
            ])
            ->renderHook(
                'panels::body.end',
                fn () => Blade::render(<<<HTML
                    <style>
                        .custom-stats-card {
                            transition: background-color 0.3s ease-in-out;
                        }
                        .custom-stats-card:hover {
                            background-color: #A21CAF !important; /* fuchsia-700 */
                            color: #fff !important;
                        }
                        .custom-stats-card:hover > * {
                            color: #fff !important;
                        }
                    </style>
                HTML)
            );
    }
}
