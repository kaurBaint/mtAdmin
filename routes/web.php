<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // User Management
    Route::get('/user-management', [UserController::class, 'index'])->name('users.index');
    Route::get('/un-approved-users-list', [UserController::class, 'unapproved'])->name('users.unapproved');
    Route::get('/view-user/{id}', [UserController::class, 'show'])->name('users.show');
    Route::post('/user-status/{id}', [UserController::class, 'updateStatus'])->name('users.status');
    Route::post('/betting-status/{id}', [UserController::class, 'updateBettingStatus'])->name('users.betting-status');
    Route::post('/transfer-status/{id}', [UserController::class, 'updateTransferStatus'])->name('users.transfer-status');
    
    // Game Management
    Route::get('/game-name', [GameController::class, 'index'])->name('games.index');
    Route::post('/game-name', [GameController::class, 'store'])->name('games.store');
    Route::get('/game-rates', [GameController::class, 'rates'])->name('games.rates');
    Route::post('/game-rates', [GameController::class, 'updateRates'])->name('games.update-rates');
    
    // Result Declaration
    Route::get('/declare-result', [ResultController::class, 'index'])->name('results.index');
    Route::post('/declare-result', [ResultController::class, 'declare'])->name('results.declare');
    
    // Wallet Management
    Route::get('/fund-request-management', [WalletController::class, 'fundRequests'])->name('wallet.fund-requests');
    Route::get('/withdraw-request-management', [WalletController::class, 'withdrawRequests'])->name('wallet.withdraw-requests');
    Route::post('/approve-withdraw/{id}', [WalletController::class, 'approveWithdraw'])->name('wallet.approve-withdraw');
    Route::post('/reject-withdraw/{id}', [WalletController::class, 'rejectWithdraw'])->name('wallet.reject-withdraw');
    
    // Reports
    Route::get('/user-bid-history', [ReportController::class, 'bidHistory'])->name('reports.bid-history');
    Route::get('/winning-report', [ReportController::class, 'winningReport'])->name('reports.winning');
    Route::get('/customer-sell-report', [ReportController::class, 'sellReport'])->name('reports.sell');
    
    // Settings
    Route::get('/main-settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/update-account', [SettingsController::class, 'updateAccount'])->name('settings.update-account');
    Route::post('/update-limits', [SettingsController::class, 'updateLimits'])->name('settings.update-limits');
});

