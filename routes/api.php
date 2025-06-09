<?php

use App\Modules\External\Http\Controllers\DealController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

Route::post('auth/login', [AuthController::class, 'login'])->name('api.login');

Route::group(['middleware' => ['auth:sanctum', 'auth.check']], static function () {
    Route::post('auth/logout', [AuthController::class, 'logOut'])->name('api.logout');
    Route::post('external/deal/bg', [DealController::class, 'createBgByWPForm'])->withoutMiddleware(['csrf'])->name('crm.deals.create-bg-by-w-p-form');
    Route::post('external/deal/credit', [DealController::class, 'createCreditByWPForm'])->withoutMiddleware(['csrf'])->name('crm.deals.create-credit-by-w-p-form');
});
