<?php

use App\Http\Controllers\Web\IndexController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Calculator\BankCalculatorController;

Route::get('/', [IndexController::class, 'index'])->name('web.index');
Route::get('/auth/login', [IndexController::class, 'login'])->name('web.login');
Route::get('/auth/token/{token}', [IndexController::class, 'token'])->name('web.token');
Route::get('/auth/password/reset', [IndexController::class, 'reset'])->name('web.password.reset');


// Калькулятор банков
Route::get('/calculator/deal/{dealId}/banks', [BankCalculatorController::class, 'calculate']);

Route::group(['middleware' => 'auth'], static function () {
    Route::get('/app', [IndexController::class, 'app'])->name('web.app');
    Route::get('/app/{any}', [IndexController::class, 'app'])->where('any', '.*')->name('web.app.all');
    Route::get('/analytics', [IndexController::class, 'analytics'])->name('web.analytics');
    Route::get('/analytics/{any}', [IndexController::class, 'analytics'])->where('any', '.*')->name('web.analytics.all');
});
