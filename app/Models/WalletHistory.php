<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WalletHistory extends Model
{
    use HasFactory;

    protected $table = 'wallet_history';

    protected $fillable = [
        'status',
        'date',
        'time',
        'amount',
        'updated_amount',
        'remark',
        'phone_number',
    ];
}

