<?php

namespace App\Http\Controllers;

use App\Models\AdminSettings;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = AdminSettings::first();
        return view('settings.index', compact('settings'));
    }

    public function updateAccount(Request $request)
    {
        $settings = AdminSettings::first();
        
        $settings->update([
            'ac_name' => $request->ac_name,
            'ac_number' => $request->ac_number,
            'ifsc_code' => $request->ifsc_code,
        ]);

        return back()->with('success', 'Account details updated successfully');
    }

    public function updateLimits(Request $request)
    {
        $settings = AdminSettings::first();
        
        $settings->update([
            'min_deposite' => $request->min_deposite,
            'max_deposite' => $request->max_deposite,
            'min_withdrawal' => $request->min_withdrawal,
            'max_withdrawal' => $request->max_withdrawal,
            'min_transfer' => $request->min_transfer,
            'max_transfer' => $request->max_transfer,
            'min_bid_amt' => $request->min_bid_amt,
            'max_bid_amt' => $request->max_bid_amt,
            'Dragon_bonus' => $request->Dragon_bonus,
            'min_wallet_amount' => $request->min_wallet_amt,
        ]);

        return back()->with('success', 'Limits updated successfully');
    }
}

