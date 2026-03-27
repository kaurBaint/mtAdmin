<?php

namespace App\Http\Controllers;

use App\Models\UserBidHistory;
use App\Models\ResultChart;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function bidHistory()
    {
        return view('reports.bid-history');
    }

    public function winningReport()
    {
        return view('reports.winning');
    }

    public function sellReport()
    {
        return view('reports.sell');
    }
}

