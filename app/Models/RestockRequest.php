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
        'notified_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'pharmacy_notified_at' => 'datetime',
        'fulfilled_at' => 'datetime',
        'dispatch_date_time' => 'datetime', // New
        'medicines_snapshot' => 'array',
        'pharmacy_notified' => 'boolean',
    ];

    // ─────────────────────────────────────────────────────────────
    // Relationships
    // ─────────────────────────────────────────────────────────────

    public function pharmacy(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Pharmacy::class);
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewedBy(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // ─────────────────────────────────────────────────────────────
    // Query Scopes
    // ─────────────────────────────────────────────────────────────

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeFulfilled($query)
    {
        return $query->where('status', 'fulfilled');
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeForPharmacy($query, $pharmacyId)
    {
        return $query->where('pharmacy_id', $pharmacyId);
    }

    // ─────────────────────────────────────────────────────────────
    // Helper Methods
    // ─────────────────────────────────────────────────────────────
    // ... existing fulfill() and helper methods ...
public function approve(?string $notes = null): void
{
    $this->update([
        'status'       => 'approved',
        'reviewed_at'  => now(),
        'reviewed_by'  => auth()->id(),
        'review_notes' => $notes,
    ]);
}

public function reject(?string $notes = null): void
{
    $this->update([
        'status'       => 'rejected',
        'reviewed_at'  => now(),
        'reviewed_by'  => auth()->id(),
        'review_notes' => $notes,
    ]);
}
    public function fulfill(): void
    {
        $medicineNames = collect($this->medicines_snapshot)->pluck('medicine_name')->filter();

        if ($medicineNames->isEmpty()) {
            $this->update(['status' => 'fulfilled', 'fulfilled_at' => now()]);
            return;
        }

        // PatientInventory now links to user_medicines, not the catalog `medicines` table
        $inventories = \App\Models\PatientInventory::where('user_id', $this->user_id)
            ->whereHas('userMedicine', fn($q) => $q->whereIn('name', $medicineNames))
            ->with('userMedicine')
            ->get()
            ->keyBy(fn($inventory) => $inventory->userMedicine->name);

        foreach ($this->medicines_snapshot as $snapshot) {
            $medicineName = $snapshot['medicine_name'] ?? null;
            if (!$medicineName)
                continue;

            $inventory = $inventories->get($medicineName);
            if ($inventory) {
                $incrementAmount = $this->quantity_to_dispatch ?? 30;

                // CA-21: in-app approval already happened (this method runs after approval);
                // CA-20: log this as a stock adjustment for history/audit purposes
                $inventory->adjustStock(
                    amount: $incrementAmount,
                    reason: 'restock_approval',
                    notes: "Fulfilled via restock request #{$this->id} from pharmacy."
                );
            }
        }

        $this->update(['status' => 'fulfilled', 'fulfilled_at' => now()]);
    }

}