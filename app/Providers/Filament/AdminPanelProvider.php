<?php

namespace App\Providers\Filament;

use Filament\FontProviders\GoogleFontProvider;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationBuilder;
use Filament\Pages\Dashboard;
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
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Middleware\ShareErrorsFromSession;
// use lockscreen\FilamentLockscreen\Lockscreen;
use Rupadana\ApiService\ApiServicePlugin;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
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
                'primary' => Color::Purple,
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
            ->pages([
                Dashboard::class,
                \App\Filament\Pages\RolesAndPermissions::class,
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
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->viteTheme('resources/css/app.css')
            ->navigation(function (NavigationBuilder $builder): NavigationBuilder {
                try {
                    if (! Auth::check()) {
                        redirect('/logout');
                    }
                    $user = Auth::user();

                    // Always show the Menu resource for superadmins as an entry point.
                    if ($user->hasRole(1)) {
                        $discoveredResources = \Filament\Facades\Filament::getResources();
                        $discoveredPages = \Filament\Facades\Filament::getPages();

                        $navigationItems = [];

                        foreach ($discoveredResources as $resource) {
                            // Skip resources that belong to a cluster
                            if (method_exists($resource, 'getCluster') && $resource::getCluster()) {
                                continue;
                            }
                            if ($resource::shouldRegisterNavigation()) {
                                $group = $resource::getNavigationGroup() ?? '';
                                $sort = $resource::getNavigationSort() ?? 0;
                                $item = \Filament\Navigation\NavigationItem::make($resource::getNavigationLabel())
                                    ->group($group)
                                    ->icon($resource::getNavigationIcon())
                                    ->url($resource::getUrl('index'))
                                    ->sort($sort);

                                $navigationItems[$group][] = $item;

                            }
                        }
                        $builder->item(
                            \Filament\Navigation\NavigationItem::make('Menus')
                                ->icon(\Filament\Support\Icons\Heroicon::OutlinedRectangleStack)
                                ->url(\App\Filament\Resources\Menus\MenuResource::getUrl('index'))
                                ->isActiveWhen(fn () => request()->routeIs(\App\Filament\Resources\Menus\MenuResource::getRouteBaseName().'.*'))
                        );
                    }

                    foreach ($discoveredPages as $page) {
                        if ($page::shouldRegisterNavigation() && $page !== \Filament\Pages\Dashboard::class) {
                            $group = $page::getNavigationGroup() ?? '';
                            $sort = $page::getNavigationSort() ?? 0;
                            $item = \Filament\Navigation\NavigationItem::make($page::getNavigationLabel())
                                ->group($group)
                                ->icon($page::getNavigationIcon())
                                ->url($page::getUrl())
                                ->sort($sort);
                            $navigationItems[$group][] = $item; // I assume this is a typo and should be $navigationItems[$group][] = $builder->item(...);
                        }
                    }

                    foreach ($navigationItems as $group => $items) {
                        usort($items, fn ($a, $b) => $a->getSort() <=> $b->getSort());
                        if ($group) {
                            $builder->group(\Filament\Navigation\NavigationGroup::make($group)
                                ->items($items)
                            );
                        } else {
                            foreach ($items as $item) {
                                $builder->item($item);
                            }
                        }
                    }
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('Dynamic Navigation Error: '.$e->getMessage());

                    return $builder;
                }

                return $builder;
            })
            ->plugins([
                ApiServicePlugin::make(),
                // Lockscreen::make()
                //     ->usingCustomTableColumns('email', 'password') // Use custom table columns. Default:  email, password.
                //     ->enableRateLimit() // Enable rate limit for the lockscreen. Default: Enable, 5 attempts in 1 minute.
                //     ->setUrl('lockscreen') // Customize the lockscreen url.
                //     ->enableIdleTimeout() // Enable auto lock during idle time. Default: Enable, 30 minutes.
                //     ->disableDisplayName() // Display the name of the user based on the attribute supplied. Default: name
                //     ->icon(asset('logo.png')) // Customize the icon of the lockscreen.
                //     ->enablePlugin(), // Enable the plugin.
            ]);
    }
}
