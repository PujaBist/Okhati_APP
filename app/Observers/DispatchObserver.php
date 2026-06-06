<?php

namespace App\Observers;

use App\Models\Dispatch;
use App\Services\LowStockAlertService;

class DispatchObserver
{
    /**
     * When a dispatch is created, automatically add
     * the dispatched quantity to the dose's stock.
     *
     * This ensures stock can only increase through a real,
     * recorded dispatch — not by manual pharmacist edits.
     */
    public function created(Dispatch $dispatch): void
    {
        $dose = $dispatch->dose;

        if ($dose) {
            $dose->increment('stock', $dispatch->quantity);
            
            // Check for low stock alerts after stock update
            $alertService = app(LowStockAlertService::class);
            $alertService->checkAfterDispatch($dose->fresh());
        }
    }

    /**
     * When a dispatch is deleted, reverse the stock addition.
     */
    public function deleted(Dispatch $dispatch): void
    {
        $dose = $dispatch->dose;

        if ($dose) {
            $newStock = max(0, $dose->stock - $dispatch->quantity);
            $dose->update(['stock' => $newStock]);
            
            // Re-check alerts after stock change
            $alertService = app(LowStockAlertService::class);
            $alertService->checkAfterDispatch($dose->fresh());
        }
    }
}
