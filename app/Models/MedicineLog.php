<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicineLog extends Model
{
    protected $fillable = [
        'user_medicine_id',
        'user_id',
        'status',
        'skip_reason',
        'logged_at',
        'scheduled_at',
    ];

    protected function casts(): array
    {
        return [
            'logged_at' => 'datetime',
            'scheduled_at' => 'datetime',
        ];
    }

    public function userMedicine(): BelongsTo
    {
        return $this->belongsTo(UserMedicine::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}