<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MedicineGroup extends Model
{
    protected $fillable = ['provider_id', 'name', 'type', 'is_reusable'];

    /**
     * The Doctor/Pharmacist who created this medicine group.
     */
    public function provider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'provider_id');
    }

    /**
     * The specific medicines and dosages inside this group.
     */
    public function items(): HasMany
    {
        return $this->hasMany(MedicineGroupItem::class);
    }
}