<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PharmacyOtp extends Model
{
    protected $fillable = [
        'user_id',
        'pharmacy_id',
        'otp',
        'expires_at',
        'used',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'used'       => 'boolean',
    ];

    // ──────────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pharmacy(): BelongsTo
    {
        return $this->belongsTo(Pharmacy::class);
    }

    // ──────────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────────

    /** Only OTPs that are still valid (not expired, not used). */
    public function scopeValid($query)
    {
        return $query
            ->where('used', false)
            ->where('expires_at', '>', now());
    }

    // ──────────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────────

    /** Mark this OTP as consumed. */
    public function markUsed(): void
    {
        $this->update(['used' => true]);
    }

    /**
     * Generate and store a fresh 6-digit OTP for a user.
     * Any previous OTPs for the same user are invalidated first.
     */
    public static function generateFor(User $user, int $expiryMinutes = 10): self
    {
        // Invalidate any unexpired OTPs for this user
        static::where('user_id', $user->id)
            ->where('used', false)
            ->update(['used' => true]);

        return static::create([
            'user_id'    => $user->id,
            'pharmacy_id' => null,          // not yet bound to a pharmacy
            'otp'        => (string) random_int(100000, 999999),
            'expires_at' => now()->addMinutes($expiryMinutes),
            'used'       => false,
        ]);
    }
}
