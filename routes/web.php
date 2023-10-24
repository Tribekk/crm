<?php

use App\Http\Controllers\Web\IndexController;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexController::class, 'index'])->name('web.index');
Route::get('/auth/login', [IndexController::class, 'login'])->name('web.login');

Route::group(['middleware' => 'auth'], static function () {
    Route::get('/app', [IndexController::class, 'app'])->name('web.app');
    Route::get('/app/{any}', [IndexController::class, 'app'])->where('any', '.*')->name('web.app.all');
});
