<?php

namespace App\Providers;

use App\Http\Responses\LoginResponse;
use App\Models\Pharmacist;

use App\Policies\PharmacistPolicy;
use Filament\Http\Responses\Auth\Contracts\LoginResponse as LoginResponseContract;
use Illuminate\Database\Eloquent\Relations\Relation;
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

  Relation::morphMap([
    'medicine' => \App\Models\Medicine::class,
    'group'    => \App\Models\MedicineGroup::class,
]);
        
        // Monitor patient inventory for low stock alerts
        \App\Models\PatientInventory::observe(\App\Observers\PatientInventoryObserver::class);
        
        // Send notifications when patient accepts/rejects shared medicine/group
        \App\Models\SharedMedicineRequest::observe(\App\Observers\SharedMedicineRequestObserver::class);
        
        // Send notifications when restock request is approved/rejected
        \App\Models\RestockRequest::observe(\App\Observers\RestockRequestObserver::class);
    }
}