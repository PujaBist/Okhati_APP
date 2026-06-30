<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockAdjustment extends Model
{
    protected $fillable = [
        'patient_inventory_id',
        'user_id',
        'previous_stock',
        'adjustment',
        'new_stock',
        'reason',
        'notes',
    ];

    public function patientInventory(): BelongsTo
    {
        return $this->belongsTo(PatientInventory::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}