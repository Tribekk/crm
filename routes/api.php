<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

Route::post('auth/login', [AuthController::class, 'login'])->name('api.login');

Route::group(['middleware' => ['auth:sanctum', 'auth.check']], static function () {
    Route::post('auth/logout', [AuthController::class, 'logOut'])->name('api.logout');
});

