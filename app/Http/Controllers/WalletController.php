<?php

namespace App\Http\Controllers;

use App\Models\UserFundRequest;
use App\Models\UserWithdrawRequest;
use App\Models\UserInfo;
use App\Models\WalletHistory;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function fundRequests()
    {
        return view('wallet.fund-requests');
    }

    public function withdrawRequests()
    {
        return view('wallet.withdraw-requests');
    }

    public function approveWithdraw(Request $request, $id)
    {
        $withdraw = UserWithdrawRequest::findOrFail($id);
        
        $user = UserInfo::where('phone', $withdraw->username)->first();
        
        if ($user->wallet < $withdraw->points) {
            return back()->with('error', 'Insufficient wallet balance');
        }

        $withdraw->status = 1;
        $withdraw->remark = $request->remark ?? 'Approved';
        $withdraw->save();

        $user->wallet -= $withdraw->points;
        $user->save();

        WalletHistory::create([
            'status' => 0,
            'date' => date('Y-m-d'),
            'time' => date('H:i:s'),
            'amount' => $withdraw->points,
            'updated_amount' => $user->wallet,
            'remark' => 'Withdrawal Approved',
            'phone_number' => $user->phone,
        ]);

        return back()->with('success', 'Withdrawal approved successfully');
    }

    public function rejectWithdraw(Request $request, $id)
    {
        $withdraw = UserWithdrawRequest::findOrFail($id);
        $withdraw->status = 0;
        $withdraw->remark = $request->remark ?? 'Rejected';
        $withdraw->save();

        return back()->with('success', 'Withdrawal rejected');
    }
}

