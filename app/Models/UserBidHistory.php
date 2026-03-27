<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserBidHistory extends Model
{
    use HasFactory;

    protected $table = 'user_bid_history';

    protected $fillable = [
        'username',
        'game_name',
        'game_type',
        'date',
        'points_action',
        'open_digit',
        'close_digit',
        'open_pana',
        'close_pana',
    ];
}

