<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestockRequest extends Model
{
    protected $fillable = [
        'pharmacy_id',
        'user_id',
        'status',
        'notified_at',
        'medicines_snapshot',
        'reviewed_by',
        'reviewed_at',
        'pharmacy_notified',
        'pharmacy_notified_at',
        'review_notes',
        'fulfilled_at',
        // New fields
        'otp_code',
        'quantity_to_dispatch',
        'frequency',
        'dosage_time',
        'prescription_details',
        'dispatch_date_time',
        'notes',
    ];

    protected $casts = [
        'notified_at'          => 'datetime',
        'reviewed_at'          => 'datetime',
        'pharmacy_notified_at' => 'datetime',
        'fulfilled_at'         => 'datetime',
        'dispatch_date_time'   => 'datetime', // New
        'medicines_snapshot'   => 'array',
        'pharmacy_notified'    => 'boolean',
    ];

    // ... existing fulfill() and helper methods ...

    public function fulfill(): void
    {
        // 1. Loop through snapshots to update stock
        foreach ($this->medicines_snapshot as $snapshot) {
            $inventory = \App\Models\PatientInventory::where('user_id', $this->user_id)
                ->whereHas('medicine', fn($q) => $q->where('name', $snapshot['medicine_name']))
                ->first();

            if ($inventory) {
                // Use the new 'quantity_to_dispatch' instead of hardcoded 30
                $incrementAmount = $this->quantity_to_dispatch ?? 30;
                $inventory->increment('current_stock', $incrementAmount);
                $inventory->updateAlertStatus();
            }
        }

        // 2. Mark the request as fulfilled
        $this->update([
            'status' => 'fulfilled',
            'fulfilled_at' => now(),
        ]);
    }
}