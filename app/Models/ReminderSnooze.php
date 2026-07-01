<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReminderSnooze extends Model
{
    protected $fillable = [
        'reminder_id',
        'user_id',
        'snoozed_at',
        'snooze_until',
        'duration_minutes',
    ];

    protected function casts(): array
    {
        return [
            'snoozed_at'   => 'datetime',
            'snooze_until' => 'datetime',
        ];
    }

    public function reminder(): BelongsTo
    {
        return $this->belongsTo(Reminder::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}