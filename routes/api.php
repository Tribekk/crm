<?php

use App\Modules\External\Http\Controllers\DealController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

Route::post('auth/login', [AuthController::class, 'login'])->name('api.login');

Route::group(['middleware' => ['auth:sanctum', 'auth.check']], static function () {
    Route::post('auth/logout', [AuthController::class, 'logOut'])->name('api.logout');
    Route::get('external/deal/bg', [DealController::class, 'createBgByWPForm'])->name('crm.deals.create-bg-by-w-p-form');
    Route::get('external/deal/credit', [DealController::class, 'createCreditByWPForm'])->name('crm.deals.create-credit-by-w-p-form');
});

Route::prefix('external/deals')->group(static function () {
    Route::post('/sipuni/event', [DealController::class, 'sipuniEvent']);
    Route::get('/sipuni/event', [DealController::class, 'sipuniEvent']);
});
