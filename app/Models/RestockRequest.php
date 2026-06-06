<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
    ];

    protected $casts = [
        'notified_at'            => 'datetime',
        'reviewed_at'            => 'datetime',
        'pharmacy_notified_at'   => 'datetime',
        'medicines_snapshot'     => 'array',
        'pharmacy_notified'      => 'boolean',
    ];

    // ─────────────────────────────────────────────────────────────
    // Relationships
    // ─────────────────────────────────────────────────────────────

    public function pharmacy(): BelongsTo
    {
        return $this->belongsTo(Pharmacy::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // ─────────────────────────────────────────────────────────────
    // Helper Methods
    // ─────────────────────────────────────────────────────────────

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function isFulfilled(): bool
    {
        return $this->status === 'fulfilled';
    }

    public function approve(?string $notes = null): void
    {
        $this->update([
            'status' => 'approved',
            'reviewed_at' => now(),
            'review_notes' => $notes,
        ]);
    }

    public function reject(?string $reason = null): void
    {
        $this->update([
            'status' => 'rejected',
            'reviewed_at' => now(),
            'review_notes' => $reason,
        ]);
    }
    
    public function fulfill(): void
    {
        $this->update([
            'status' => 'fulfilled',
        ]);
    }

    // ─────────────────────────────────────────────────────────────
    // Scopes
    // ─────────────────────────────────────────────────────────────

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}
