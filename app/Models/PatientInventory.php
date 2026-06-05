<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientInventory extends Model
{
    // The table name mapping definition
    protected $table = 'patient_inventories';

    // Guarded database column access map
    protected $fillable = [
        'pharmacy_id', 
        'user_id',
        'medicine_id',
        'current_stock',
        'low_stock_threshold',
    ];

    public function pharmacy(): BelongsTo
    {
        return $this->belongsTo(Pharmacy::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }
}