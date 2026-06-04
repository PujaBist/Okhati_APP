<?php

namespace App\Providers;

use App\Http\Responses\LoginResponse;
use App\Models\Dispatch;
use App\Models\Pharmacist;
use App\Observers\DispatchObserver;
use App\Policies\PharmacistPolicy;
use Filament\Http\Responses\Auth\Contracts\LoginResponse as LoginResponseContract;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(LoginResponseContract::class, LoginResponse::class);
    }

    public function boot(): void
    {
        Gate::policy(Pharmacist::class, PharmacistPolicy::class);

        // Auto-update dose stock when a dispatch is created or deleted
        Dispatch::observe(DispatchObserver::class);
    }
}