<?php

namespace App\Observers;

use App\Models\PatientInventory;
use App\Services\PatientInventoryAlertService;

class PatientInventoryObserver
{
    /**
     * Handle the PatientInventory "created" event.
     */
    public function created(PatientInventory $inventory): void
    {
        // Update alert status when created
        $inventory->updateAlertStatus();
        
        // Check if we need to send alert
        $alertService = app(PatientInventoryAlertService::class);
        $alertService->checkAfterUpdate($inventory);
    }

    /**
     * Handle the PatientInventory "updated" event.
     */
    public function updated(PatientInventory $inventory): void
    {
        // Only check if stock or threshold changed
        if ($inventory->wasChanged(['current_stock', 'low_stock_threshold'])) {
            $inventory->updateAlertStatus();
            
            $alertService = app(PatientInventoryAlertService::class);
            $alertService->checkAfterUpdate($inventory);
        }
    }
}
