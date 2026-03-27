<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GameTime extends Model
{
    use HasFactory;

    protected $table = 'game_time';

    protected $fillable = [
        'game',
        'day',
        'open_time',
        'close_time',
        'status',
    ];
}

