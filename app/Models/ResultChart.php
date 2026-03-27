<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResultChart extends Model
{
    use HasFactory;

    protected $table = 'result_chart';

    protected $fillable = [
        'game_name',
        'date',
        'open_panna',
        'open_digit',
        'close_panna',
        'close_digit',
        'status',
    ];
}

