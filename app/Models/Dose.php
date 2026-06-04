<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dose extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'medicine_id',
        'frequency',
        'stock',
        'reminder',
        'start_datetime',
        'strict_mode',
    ];

    protected $casts = [
        'start_datetime' => 'datetime',
        'reminder'       => 'boolean',
        'strict_mode'    => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }

    public function dispatches(): HasMany
    {
        return $this->hasMany(Dispatch::class);
    }
}