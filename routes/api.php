<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;


Route::post('auth/login', [AuthController::class, 'login'])->name('api.login');

Route::group(['middleware' => 'auth:sanctum'], static function () {
    Route::post('auth/logout', [AuthController::class, 'logOut'])->name('api.logout');
});

// region статистика
Route::prefix('statistic')
    ->group(static function () {
        Route::prefix('bids')->group(function () {
            Route::get('daily-status', [AdminBidStatisticController::class, 'dailyStatistic']);
            Route::get('created', [AdminBidStatisticController::class, 'createdBids']);
            Route::get('created/conversion', [AdminBidStatisticController::class, 'getConversion']);
            Route::get('released', [AdminBidStatisticController::class, 'releasedBids']);
            Route::get('rates/average', [AdminBidStatisticController::class, 'averageRates']);
        });
    });
// endregion
