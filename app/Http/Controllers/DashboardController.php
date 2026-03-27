<?php

namespace App\Http\Controllers;

use App\Models\UserInfo;
use App\Models\GameTime;
use App\Models\UserBidHistory;
use App\Models\WalletHistory;
use App\Models\UserWithdrawRequest;
use App\Models\UserAutoDeposite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $unapprovedUsers = UserInfo::where('status', '0')->count();
        $approvedUsers = UserInfo::where('status', '1')->count();
        $totalUsers = UserInfo::count();
        
        $today = date('Y-m-d');
        $todayUsers = UserInfo::where('date', '>=', $today)->count();
        
        $usersPlayedToday = UserBidHistory::where('date', $today)
            ->distinct('username')
            ->count('username');
        
        $totalGames = GameTime::distinct('game')->count('game');
        
        $bidAmount = UserBidHistory::where('date', $today)
            ->sum('points_action');
        
        $totalWithdrawal = UserWithdrawRequest::where('status', '1')
            ->sum('points');
        
        $manuallyDeposit = WalletHistory::where('remark', 'Points Added By Admin ')
            ->sum('amount');
        
        $upiDeposit = WalletHistory::where('remark', 'Points Added By UPI')
            ->sum('amount');
        
        $totalDeposit = $manuallyDeposit + $upiDeposit;
        
        $games = GameTime::select('game')
            ->distinct()
            ->get();

        return view('dashboard.index', compact(
            'unapprovedUsers',
            'approvedUsers',
            'totalUsers',
            'todayUsers',
            'usersPlayedToday',
            'totalGames',
            'bidAmount',
            'totalWithdrawal',
            'manuallyDeposit',
            'upiDeposit',
            'totalDeposit',
            'games'
        ));
    }
}

