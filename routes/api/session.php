<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AuthUserController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\SettingController;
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
    Route::post('email/receive', [AuthUserController::class, 'changeReceive']);

    Route::prefix('profile')->group(function () {
        Route::post('update', [AuthUserController::class, 'update']);
        Route::post('image', [AuthUserController::class, 'upload']);
        Route::delete('image', [AuthUserController::class, 'removeImage']);
    });
});

Route::prefix('settings')->group(function () {
    Route::get('/', [SettingController::class, 'index']);
    Route::post('/', [SettingController::class, 'update']);
    Route::get('/notification', [NotificationController::class, 'getNotificationSettings']);
    Route::post('/notification', [NotificationController::class, 'update']);
});

Route::prefix('notifications')->group(function () {
    Route::get('/', [NotificationController::class, 'index']);
    Route::put('/', [NotificationController::class, 'create']);
    Route::post('/mark-read', [NotificationController::class, 'markRead']);
});
