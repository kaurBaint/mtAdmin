<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAutoDeposite extends Model
{
    use HasFactory;

    protected $table = 'user_auto_deposite';

    protected $fillable = [
        'username',
        'amount',
        'status',
        'txt_date',
    ];
}

