<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;


Route::get('storage/{path}', [FileManagerController::class, 'downloadPublicFile'])->where('path', '.*');

Route::prefix('news')->group(function () {
    Route::get('/actual', [NewsController::class, 'index']);
    Route::get('/images/{fileName}', [NewsController::class, 'image']);
});

Route::prefix('auth')
    ->group(function () {
        Route::post('login', [AuthController::class, 'login']);
        Route::post('by-hash/{hash}', [AuthController::class, 'loginByHash']);

        Route::post('register', [AuthController::class, 'register']);

        Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
        Route::post('reset-password', [AuthController::class, 'resetPassword']);

    });

Route::middleware([EntityLoadThrottleMiddleware::class])->get('entity/load', [EntityController::class, 'getEntityShortInfo']);

