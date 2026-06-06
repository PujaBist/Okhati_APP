<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SharedMedicineRequest extends Model
{
    protected $fillable = [
        'pharmacy_id',
        'shared_by',
        'user_id',
        'shareable_type',
        'shareable_id',
        'status',
        'shared_at',
        'responded_at',
        'patient_message',
        'pharmacy_notified',
        'pharmacy_notified_at',
    ];

    protected $casts = [
        'shared_at' => 'datetime',
        'responded_at' => 'datetime',
        'pharmacy_notified_at' => 'datetime',
        'pharmacy_notified' => 'boolean',
    ];

    // Relationships
    public function pharmacy(): BelongsTo
    {
        return $this->belongsTo(Pharmacy::class);
    }

    public function sharedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'shared_by');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shareable(): MorphTo
    {
        return $this->morphTo();
    }

    // Helper methods
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isAccepted(): bool
    {
        return $this->status === 'accepted';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function accept(?string $message = null): void
    {
        $this->update([
            'status' => 'accepted',
            'responded_at' => now(),
            'patient_message' => $message,
        ]);
    }

    public function reject(?string $message = null): void
    {
        $this->update([
            'status' => 'rejected',
            'responded_at' => now(),
            'patient_message' => $message,
        ]);
    }

    public function getShareableNameAttribute(): string
    {
        if ($this->shareable_type === 'medicine') {
            return $this->shareable->name ?? 'Unknown Medicine';
        }
        
        return $this->shareable->name ?? 'Unknown Group';
    }
}
