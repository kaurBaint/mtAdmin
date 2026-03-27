<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AjaxController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['admin'])->prefix('ajax')->group(function () {
    Route::post('/get-bid-detail', [AjaxController::class, 'getBidDetail']);
    Route::post('/get-bids', [AjaxController::class, 'getBids']);
    Route::post('/get-game', [AjaxController::class, 'getGame']);
    Route::post('/get-result-form', [AjaxController::class, 'getResultForm']);
    Route::post('/get-winner', [AjaxController::class, 'getWinner']);
    Route::post('/get-result', [AjaxController::class, 'getResult']);
    Route::post('/get-fund-request-management', [AjaxController::class, 'getFundRequests']);
    Route::post('/get-withdraw-request-management', [AjaxController::class, 'getWithdrawRequests']);
    Route::post('/bid-win-report', [AjaxController::class, 'bidWinReport']);
});

