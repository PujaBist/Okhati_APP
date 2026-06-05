<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medicine extends Model
{
    // Keeping mass assignment flexible for your fields
    protected $guarded = [];

    /**
     * Get all group items/bundles this medicine belongs to.
     */
    public function groupItems(): HasMany
    {
        return $this->hasMany(MedicineGroupItem::class);
    }
}