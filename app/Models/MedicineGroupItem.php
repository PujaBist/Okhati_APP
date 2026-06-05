<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicineGroupItem extends Model
{
    protected $fillable = ['medicine_group_id', 'medicine_id', 'dosage', 'schedule'];

    /**
     * The medicine details for this item.
     */
    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }

    /**
     * The main prescription/bundle group this item belongs to.
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(MedicineGroup::class, 'medicine_group_id');
    }
}