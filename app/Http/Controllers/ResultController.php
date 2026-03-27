<?php

namespace App\Http\Controllers;

use App\Models\ResultChart;
use App\Models\UserBidHistory;
use App\Models\UserInfo;
use App\Models\GameRates;
use App\Models\WalletHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResultController extends Controller
{
    public function index()
    {
        return view('results.index');
    }

    public function declare(Request $request)
    {
        $request->validate([
            'game_name' => 'required',
            'date' => 'required|date',
            'session' => 'required|in:open,close',
        ]);

        $today = date('Y-m-d');
        $date = $request->date;
        
        if ($date == $today) {
            $settings = DB::table('admin_settings')->first();
            $marketOpenTime = $settings->market_open_time ?? '00:00:00';
            $dateTime = new \DateTime($marketOpenTime);
            $now = new \DateTime();
            if ($dateTime->diff($now)->format('%R') == '+') {
                $date = $date;
            } else {
                $date = date('Y-m-d', strtotime($date . ' -1 day'));
            }
        }

        $session = $request->session;
        
        if ($session == 'open') {
            $openPana = $request->open_pana;
            $openResult = $request->open_result;
            $closePana = '';
            $closeResult = '';
        } else {
            $closePana = $request->close_pana;
            $closeResult = $request->close_result;
            $openPana = '';
            $openResult = '';
        }

        $result = ResultChart::where('date', $date)
            ->where('game_name', $request->game_name)
            ->first();

        if ($result) {
            if ($session == 'close') {
                $checkOpen = ResultChart::where('game_name', $request->game_name)
                    ->where('date', $date)
                    ->whereNotNull('open_panna')
                    ->whereNotNull('open_digit')
                    ->first();
                
                if (!$checkOpen) {
                    return back()->with('error', 'Please declare Open Result first.');
                }
                
                $checkClose = ResultChart::where('game_name', $request->game_name)
                    ->where('date', $date)
                    ->whereNotNull('close_panna')
                    ->whereNotNull('close_digit')
                    ->first();
                
                if ($checkClose) {
                    return back()->with('error', 'Result Already Declared.');
                }
                
                $result->close_panna = $closePana;
                $result->close_digit = $closeResult;
                $result->save();
            } else {
                $checkOpen = ResultChart::where('game_name', $request->game_name)
                    ->where('date', $date)
                    ->whereNotNull('open_panna')
                    ->whereNotNull('open_digit')
                    ->first();
                
                if ($checkOpen) {
                    return back()->with('error', 'Result Already Declared.');
                }
                
                $result->open_panna = $openPana;
                $result->open_digit = $openResult;
                $result->save();
            }
        } else {
            if ($session == 'close') {
                return back()->with('error', 'Please declare Open Result first.');
            }
            
            ResultChart::create([
                'game_name' => $request->game_name,
                'date' => $date,
                'open_panna' => $openPana,
                'open_digit' => $openResult,
                'close_panna' => $closePana,
                'close_digit' => $closeResult,
                'status' => 1,
            ]);
        }

        // Calculate winners and update wallets
        $this->calculateWinners($request->game_name, $date, $session, $openPana, $openResult, $closePana, $closeResult);

        return back()->with('success', 'Result Declared Successfully.');
    }

    private function calculateWinners($gameName, $date, $session, $openPana, $openResult, $closePana, $closeResult)
    {
        // Get result chart
        $resultChart = ResultChart::where('game_name', $gameName)
            ->where('date', $date)
            ->first();

        if (!$resultChart) {
            return;
        }

        $openDigit = $resultChart->open_digit;
        $closeDigit = $resultChart->close_digit;
        $openPanna = $resultChart->open_panna;
        $closePanna = $resultChart->close_panna;

        // Calculate winners for different game types
        $this->processWinners($gameName, $date, $openPana, $openResult, $closePana, $closeResult, $openDigit, $closeDigit, $openPanna, $closePanna);
    }

    private function processWinners($gameName, $date, $openPana, $openResult, $closePana, $closeResult, $openDigit, $closeDigit, $openPanna, $closePanna)
    {
        // Open Pana Winners
        if ($openPana) {
            $winners = UserBidHistory::where('game_name', $gameName)
                ->where('date', $date)
                ->where('open_pana', $openPana)
                ->whereNotIn('game_type', ['Half Sangam', 'Full Sangam'])
                ->get();

            foreach ($winners as $bid) {
                $this->awardWinner($bid, $date, 'open', $openPana, null);
            }
        }

        // Close Pana Winners
        if ($closePana) {
            $winners = UserBidHistory::where('game_name', $gameName)
                ->where('date', $date)
                ->where('close_pana', $closePana)
                ->whereNotIn('game_type', ['Half Sangam', 'Full Sangam'])
                ->get();

            foreach ($winners as $bid) {
                $this->awardWinner($bid, $date, 'close', null, $closePana);
            }
        }

        // Jodi Digit Winners
        if ($openDigit && $closeDigit) {
            $winners = UserBidHistory::where('game_name', $gameName)
                ->where('date', $date)
                ->where('game_type', 'Jodi Digit')
                ->where('open_digit', $openDigit)
                ->where('close_digit', $closeDigit)
                ->get();

            foreach ($winners as $bid) {
                $this->awardWinner($bid, $date, 'jodi', $openDigit, $closeDigit);
            }
        }

        // Single Digit Winners
        if ($openResult) {
            $winners = UserBidHistory::where('game_name', $gameName)
                ->where('date', $date)
                ->where('game_type', 'Single Digit')
                ->where('open_digit', $openResult)
                ->where('close_digit', 'NA')
                ->get();

            foreach ($winners as $bid) {
                $this->awardWinner($bid, $date, 'open_digit', $openResult, null);
            }
        }

        if ($closeResult) {
            $winners = UserBidHistory::where('game_name', $gameName)
                ->where('date', $date)
                ->where('game_type', 'Single Digit')
                ->where('close_digit', $closeResult)
                ->where('open_digit', 'NA')
                ->get();

            foreach ($winners as $bid) {
                $this->awardWinner($bid, $date, 'close_digit', null, $closeResult);
            }
        }

        // Half Sangam Winners
        if ($openDigit && $closePanna) {
            $winners = UserBidHistory::where('game_name', $gameName)
                ->where('date', $date)
                ->where('game_type', 'Half Sangam')
                ->where('open_digit', $openDigit)
                ->where('close_pana', $closePanna)
                ->get();

            foreach ($winners as $bid) {
                $this->awardWinner($bid, $date, 'half_sangam', $openDigit, $closePanna);
            }
        }

        // Full Sangam Winners
        if ($openPanna && $closePanna) {
            $winners = UserBidHistory::where('game_name', $gameName)
                ->where('date', $date)
                ->where('game_type', 'Full Sangam')
                ->where('open_pana', $openPanna)
                ->where('close_pana', $closePanna)
                ->get();

            foreach ($winners as $bid) {
                $this->awardWinner($bid, $date, 'full_sangam', $openPanna, $closePanna);
            }
        }
    }

    private function awardWinner($bid, $date, $type, $openValue, $closeValue)
    {
        $gameRate = GameRates::where('type', $bid->game_type)->first();
        
        if (!$gameRate) {
            return;
        }

        $winAmount = round(($gameRate->max_value / $gameRate->min_value) * $bid->points_action);

        // Insert winning report
        DB::table('user_winning_report')->insert([
            'date' => $date,
            'username' => $bid->username,
            'game_name' => $bid->game_name,
            'game_type' => $bid->game_type,
            'session' => $type,
            'winning_points' => $winAmount,
            'points_action' => $bid->points_action,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Update user wallet
        $user = UserInfo::where('phone', $bid->username)->first();
        if ($user) {
            $newWallet = $user->wallet + $winAmount;
            $user->wallet = $newWallet;
            $user->save();

            // Add wallet history
            WalletHistory::create([
                'status' => 1,
                'date' => date('Y-m-d'),
                'time' => date('H:i:s'),
                'amount' => $winAmount,
                'updated_amount' => $newWallet,
                'remark' => ucfirst(str_replace('_', ' ', $type)) . ' Winning Reward',
                'phone_number' => $bid->username,
            ]);
        }
    }
}

