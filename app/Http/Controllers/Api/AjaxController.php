<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GameTime;
use App\Models\UserBidHistory;
use App\Models\ResultChart;
use App\Models\UserFundRequest;
use App\Models\UserWithdrawRequest;
use Illuminate\Support\Facades\DB;

class AjaxController extends Controller
{
    public function getBidDetail(Request $request)
    {
        $gameName = $request->input('id');
        
        if ($gameName == 'all') {
            $amount = UserBidHistory::where('date', date('Y-m-d'))->sum('points_action');
        } else {
            $amount = UserBidHistory::where('game_name', $gameName)
                ->where('date', date('Y-m-d'))
                ->sum('points_action');
        }
        
        return response()->json(['amount' => $amount ?? 0]);
    }

    public function getBids(Request $request)
    {
        $gameName = $request->input('name');
        $market = $request->input('market');
        $date = date('Y-m-d');
        
        $query = UserBidHistory::where('date', $date);
        
        if ($gameName && $gameName != 'all') {
            $query->where('game_name', $gameName);
        }
        
        $bids = [];
        for ($i = 0; $i <= 9; $i++) {
            if ($market == 'open_digit') {
                $bidCount = (clone $query)->where('open_digit', $i)->count();
                $bidAmount = (clone $query)->where('open_digit', $i)->sum('points_action');
            } else {
                $bidCount = (clone $query)->where('close_digit', $i)->count();
                $bidAmount = (clone $query)->where('close_digit', $i)->sum('points_action');
            }
            
            $bids[$i] = [
                'count' => $bidCount,
                'amount' => $bidAmount ?? 0
            ];
        }
        
        return view('ajax.bids', compact('bids'));
    }

    public function getGame(Request $request)
    {
        $date = $request->input('date');
        $games = GameTime::where('day', date('l', strtotime($date)))
            ->distinct('game')
            ->pluck('game');
        
        $html = '<select class="form-control" name="game_name" id="game_name" required>';
        $html .= '<option value="">-Select Game Name-</option>';
        foreach ($games as $game) {
            $html .= '<option value="' . $game . '">' . $game . '</option>';
        }
        $html .= '</select>';
        
        return response($html);
    }

    public function getResultForm(Request $request)
    {
        $game = $request->input('game');
        $date = $request->input('date');
        $session = $request->input('session');
        
        // Return form HTML based on session
        return view('ajax.result-form', compact('game', 'date', 'session'));
    }

    public function getWinner(Request $request)
    {
        $gameName = $request->input('name');
        $date = $request->input('date');
        $session = $request->input('session');
        $pana = $request->input('pana');
        $digit = $request->input('digit');
        
        // Get winners logic
        $winners = UserBidHistory::where('game_name', $gameName)
            ->where('date', $date)
            ->get();
        
        return view('ajax.winner-list', compact('winners'));
    }

    public function getResult(Request $request)
    {
        $date = $request->input('date');
        $results = ResultChart::where('date', $date)->get();
        
        return view('ajax.result-history', compact('results'));
    }

    public function getFundRequests(Request $request)
    {
        $date = $request->input('date');
        $requests = UserFundRequest::where('date', $date)->get();
        
        return view('ajax.fund-requests', compact('requests'));
    }

    public function getWithdrawRequests(Request $request)
    {
        $date = $request->input('date');
        $status = $request->input('status', 0);
        
        $requests = UserWithdrawRequest::where('date', $date)
            ->where('status', $status)
            ->get();
        
        return view('ajax.withdraw-requests', compact('requests'));
    }

    public function bidWinReport(Request $request)
    {
        $date = $request->input('date');
        $gameName = $request->input('name');
        
        // Get bid win report data
        return view('ajax.bid-win-report', compact('date', 'gameName'));
    }
}

