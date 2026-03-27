<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GameRates extends Model
{
    use HasFactory;

    protected $table = 'game_rates';

    protected $fillable = [
        'type',
        'min_value',
        'max_value',
    ];
}

