<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AuthUserController;
use App\Http\Controllers\Api\NotificationController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('utm', [AuthUserController::class, 'setUtm']);
    Route::post('ab/click', [AuthUserController::class, 'abClick']);
    Route::post('diagnostics/send', [AuthUserController::class, 'diagnosticSend']);
    Route::get('session', [AuthUserController::class, 'session']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::prefix('password')->name('password.')->group(function () {
        Route::post('/change', [AuthUserController::class, 'changePassword'])->name('change');
        Route::post('/confirm', [AuthUserController::class, 'confirmPassword'])->name('confirm');
    });
    Route::post('info/change', [AuthUserController::class, 'changeInfo'])->name('change-fio');
    Route::post('email/receive', [AuthUserController::class, 'changeReceive'])->name('change-receive');

});

Route::prefix('settings')->group(function () {
    Route::get('/notification', [NotificationController::class, 'getNotificationSettings']);
    Route::post('/notification', [NotificationController::class, 'update']);
});
