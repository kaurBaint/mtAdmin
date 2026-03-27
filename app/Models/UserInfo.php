<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserInfo extends Model
{
    use HasFactory;

    protected $table = 'user_info';

    protected $fillable = [
        'name',
        'phone',
        'email',
        'wallet',
        'status',
        'betting_status',
        'transfer_status',
        'date',
    ];

    public function bidHistory()
    {
        return $this->hasMany(UserBidHistory::class, 'username', 'phone');
    }

    public function walletHistory()
    {
        return $this->hasMany(WalletHistory::class, 'phone_number', 'phone');
    }
}

