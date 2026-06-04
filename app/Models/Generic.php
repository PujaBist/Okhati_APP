<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Generic extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'uses',
        'benefits',
        'side_effects',
        'habit_forming',
        'dosage_form',
        'how_it_works',
        'image',
    ];
}