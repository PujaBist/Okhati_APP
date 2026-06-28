<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pharmacy extends Model
{
    protected $fillable = [
        'user_id',
        'pharmacy_name',
        'owner_name',
        'phone',
        'address',
        'drug_license_number',
        'pharmacist_registration_number',
        'pan_vat_number',
        'pharmacy_type',
        'documents_path',
        'profile_completed',
        'is_approved',
        'status',
        'suspension_reason',
        'suspended_by',
        'suspended_at',
    ];

    protected $casts = [
        'documents_path'    => 'array',
        'profile_completed' => 'boolean',
        'is_approved'       => 'boolean',
        'suspended_at'      => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** All users linked to this pharmacy via OTP. */
    public function linkedPatients(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'pharmacy_user_links')
                    ->withPivot('linked_at')
                    ->withTimestamps();
    }

    /** Raw link records. */
    public function userLinks(): HasMany
    {
        return $this->hasMany(PharmacyUserLink::class);
    }
}