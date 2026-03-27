<?php

namespace App\Http\Controllers;

use App\Models\GameTime;
use App\Models\GameRates;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index()
    {
        $day = date('l');
        $games = GameTime::where('day', $day)
            ->select('game', 'open_time', 'close_time', 'status')
            ->distinct()
            ->get()
            ->groupBy('game');
        
        return view('games.index', compact('games'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'game_name' => 'required|string',
            'open_time' => 'required',
            'close_time' => 'required',
        ]);

        $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        
        foreach ($days as $day) {
            GameTime::create([
                'game' => $request->game_name,
                'day' => $day,
                'open_time' => date('h:i a', strtotime($request->open_time)),
                'close_time' => date('h:i a', strtotime($request->close_time)),
                'status' => 1,
            ]);
        }

        return redirect()->route('games.index')->with('success', 'Game added successfully');
    }

    public function rates()
    {
        $rates = GameRates::all();
        return view('games.rates', compact('rates'));
    }

    public function updateRates(Request $request)
    {
        foreach ($request->rates as $id => $rate) {
            GameRates::where('id', $id)->update([
                'min_value' => $rate['min_value'],
                'max_value' => $rate['max_value'],
            ]);
        }

        return redirect()->route('games.rates')->with('success', 'Rates updated successfully');
    }
}

