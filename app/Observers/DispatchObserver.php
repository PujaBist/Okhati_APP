<?php

namespace App\Observers;

use App\Models\Dispatch;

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
        }
    }
}
