<?php

namespace App\Http\Controllers;

use App\Models\UserInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index');
    }

    public function unapproved()
    {
        $users = UserInfo::where('status', '0')->get();
        return view('users.unapproved', compact('users'));
    }

    public function show($id)
    {
        $user = UserInfo::findOrFail($id);
        return view('users.show', compact('user'));
    }

    public function updateStatus(Request $request, $id)
    {
        $user = UserInfo::findOrFail($id);
        $user->status = $user->status == 1 ? 0 : 1;
        $user->save();
        
        return response()->json(['success' => true]);
    }

    public function updateBettingStatus(Request $request, $id)
    {
        $user = UserInfo::findOrFail($id);
        $user->betting_status = $user->betting_status == 1 ? 0 : 1;
        $user->save();
        
        return response()->json(['success' => true]);
    }

    public function updateTransferStatus(Request $request, $id)
    {
        $user = UserInfo::findOrFail($id);
        $user->transfer_status = $user->transfer_status == 1 ? 0 : 1;
        $user->save();
        
        return response()->json(['success' => true]);
    }
}

