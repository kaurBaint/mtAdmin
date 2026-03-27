<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserFundRequest extends Model
{
    use HasFactory;

    protected $table = 'user_fund_request';

    protected $fillable = [
        'username',
        'amount',
        'status',
        'date',
    ];
}

