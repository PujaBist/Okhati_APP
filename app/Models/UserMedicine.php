<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class UserMedicine extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'medicine_id',
        'name',
        'dosage',
        'photo',
        'frequency_count',
        'frequency_unit',
        'start_date',
        'end_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'frequency_count' => 'integer',
        ];
    }

    // ── Relationships ─────────────────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function catalogMedicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class, 'medicine_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(MedicineLog::class);
    }

    // CA-10: reminders inline relationship
    public function reminders(): HasMany
    {
        return $this->hasMany(Reminder::class);
    }

    // ── Accessors ─────────────────────────────────────────────────────────────

    protected function photoUrl(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->photo ? Storage::url($this->photo) : null,
        );
    }

    protected function frequencyLabel(): Attribute
    {
        return Attribute::make(
            get: function () {
                $count = $this->frequency_count;
                $unit = $this->frequency_unit;

                $times = match ($count) {
                    1 => 'Once',
                    2 => 'Twice',
                    3 => 'Thrice',
                    default => "{$count} times",
                };

                return "{$times} {$unit}";
            }
        );
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    public function markTaken(): MedicineLog
    {
        return $this->logs()->create([
            'user_id' => $this->user_id,
            'status' => 'taken',
            'logged_at' => now(),
            'scheduled_at' => now(),
        ]);
    }

    public function markSkipped(string $reason): MedicineLog
    {
        return $this->logs()->create([
            'user_id' => $this->user_id,
            'status' => 'skipped',
            'skip_reason' => $reason,
            'logged_at' => now(),
            'scheduled_at' => now(),
        ]);
    }
}