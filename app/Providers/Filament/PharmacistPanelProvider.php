<?php

namespace App\Providers\Filament;

use App\Filament\Pharmacist\Pages\EditProfile;

use Filament\Navigation\MenuItem;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use App\Http\Middleware\PharmacistProfileMiddleware;

class PharmacistPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('pharmacist')
            ->path('pharmacist')

            ->login()
            ->passwordReset()
            
               ->userMenuItems([
            'profile' => MenuItem::make()
                ->label('Edit Profile')
                ->icon('heroicon-o-user-circle')
                ->url(fn (): string => EditProfile::getUrl()),
        ])
            ->colors(['primary' => Color::Green])
            ->discoverResources(in: app_path('Filament/Pharmacist/Resources'), for: 'App\\Filament\\Pharmacist\\Resources')
            ->discoverPages(in: app_path('Filament/Pharmacist/Pages'), for: 'App\\Filament\\Pharmacist\\Pages')
            ->pages([Dashboard::class,
            EditProfile::class])
            ->discoverWidgets(in: app_path('Filament/Pharmacist/Widgets'), for: 'App\\Filament\\Pharmacist\\Widgets')
            ->widgets([
                AccountWidget::class,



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
                PharmacistProfileMiddleware::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}