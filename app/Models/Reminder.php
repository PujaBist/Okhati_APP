<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reminder extends Model
{
    protected $fillable = [
        'user_medicine_id',
        'user_id',
        'remind_at',
        'is_active',
        'snooze_duration',
        'last_notified_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active'        => 'boolean',
            'last_notified_at' => 'datetime',
        ];
    }

    // ── Relationships ─────────────────────────────────────────────────────────

    public function userMedicine(): BelongsTo
    {
        return $this->belongsTo(UserMedicine::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function snoozes(): HasMany
    {
        return $this->hasMany(ReminderSnooze::class)->latest();
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    /**
     * CA-14: snooze this reminder for configured duration.
     */
    public function snooze(?int $minutes = null): ReminderSnooze
    {
        $duration = $minutes ?? $this->snooze_duration;

        return $this->snoozes()->create([
            'user_id'          => $this->user_id,
            'snoozed_at'       => now(),
            'snooze_until'     => now()->addMinutes($duration),
            'duration_minutes' => $duration,
        ]);
    }

    /**
     * Check if currently snoozed (suppress notification until snooze expires).
     */
    public function isSnoozed(): bool
    {
        return $this->snoozes()
            ->where('snooze_until', '>', now())
            ->exists();
    }
}