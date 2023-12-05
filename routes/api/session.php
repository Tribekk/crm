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
        Route::post('/change', [AuthUserController::class, 'changePassword']);
        Route::post('/confirm', [AuthUserController::class, 'confirmPassword']);
    });
    Route::post('info/change', [AuthUserController::class, 'changeInfo']);

    Route::post('email/receive', [AuthUserController::class, 'changeReceive']);

});

Route::prefix('settings')->group(function () {
    Route::get('/notification', [NotificationController::class, 'getNotificationSettings']);
    Route::post('/notification', [NotificationController::class, 'update']);
});

Route::prefix('notifications')->group(function () {
    Route::get('/', [NotificationController::class, 'index']);
    Route::put('/', [NotificationController::class, 'create']);
    Route::post('/mark-read', [NotificationController::class, 'markRead']);
});
