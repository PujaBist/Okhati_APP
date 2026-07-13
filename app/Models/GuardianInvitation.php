<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuardianInvitation extends Model
{
    protected $fillable = [
        'dependent_id',
        'type',
        'otp',
        'expires_at',
        'accepted_by',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
        ];
    }

    // ── Relationships ─────────────────────────────────────────────────────────

    public function dependent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dependent_id');
    }

    public function acceptedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'accepted_by');
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    public function isValid(): bool
    {
        return $this->status === 'pending' && ! $this->isExpired();
    }

    /**
     * Generate a new OTP for a patient (guardian or provider type).
     */
    public static function generateFor(int $dependentId, string $type = 'guardian'): self
    {
        // Expire previous pending invitations of same type
        self::where('dependent_id', $dependentId)
            ->where('type', $type)
            ->where('status', 'pending')
            ->update(['status' => 'expired']);

        return self::create([
            'dependent_id' => $dependentId,
            'type'         => $type,
            'otp'          => str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT),
            'expires_at'   => now()->addMinutes(20),
            'status'       => 'pending',
        ]);
    }

    /**
     * Accept invitation — link guardian to dependent.
     */
    public function accept(int $acceptedById): bool
    {
        if (! $this->isValid()) {
            return false;
        }

        if ($this->type === 'guardian') {
            $this->dependent->guardians()->syncWithoutDetaching([
                $acceptedById => ['relationship' => 'guardian'],
            ]);
        }

        $this->update([
            'accepted_by' => $acceptedById,
            'status'      => 'accepted',
        ]);

        return true;
    }
}