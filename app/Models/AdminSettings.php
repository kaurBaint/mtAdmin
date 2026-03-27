<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminSettings extends Model
{
    use HasFactory;

    protected $table = 'admin_settings';

    protected $fillable = [
        'ac_name',
        'ac_number',
        'ifsc_code',
        'app_link',
        'content',
        'upi_payment_id',
        'gpay_upi',
        'phonepepay_upi',
        'upi_name',
        'market_open_time',
        'alert_message',
        'payment_auto_approve',
        'min_deposite',
        'max_deposite',
        'min_withdrawal',
        'max_withdrawal',
        'min_transfer',
        'max_transfer',
        'min_bid_amt',
        'max_bid_amt',
        'Dragon_bonus',
        'min_wallet_amount',
        'withdraw_open_time',
        'withdraw_close_time',
        'global_batting_status',
        'barcode_payment_mode',
        'payment_barcode_image',
        'payment_upi_id',
    ];
}

