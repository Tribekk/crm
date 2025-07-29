<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AuthUserController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\SettingController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::get('session', [AuthUserController::class, 'session']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::prefix('password')->name('password.')->group(function () {
        Route::post('/change', [AuthUserController::class, 'changePassword']);
        Route::post('/confirm', [AuthUserController::class, 'confirmPassword']);
    });

    Route::prefix('profile')->group(function () {
        Route::post('update', [AuthUserController::class, 'update']);
        Route::post('notifications', [AuthUserController::class, 'notifications']);
    });
});

Route::prefix('settings')->middleware(['permissions:setting'])->group(function () {
    Route::get('/', [SettingController::class, 'index']);
    Route::post('/', [SettingController::class, 'update']);
});

Route::prefix('notifications')->group(function () {
    Route::get('/', [NotificationController::class, 'index']);
    Route::put('/', [NotificationController::class, 'create']);
    Route::post('/mark-read', [NotificationController::class, 'markRead']);
});

Route::post('widget/toggle', [AuthUserController::class, 'toggleWidget'])->name('widget.toggle');
