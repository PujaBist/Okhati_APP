<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dispatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'dose_id',
        'user_id',
        'quantity',
        'dispatch_datetime',
    ];

    protected $casts = [
        'dispatch_datetime' => 'datetime',
    ];

    public function dose(): BelongsTo
    {
        return $this->belongsTo(Dose::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}