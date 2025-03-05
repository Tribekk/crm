<?php

use App\Modules\Personnel\Http\Controllers\ProductionCalendarController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth:sanctum', 'auth.check']], static function () {
    Route::prefix('personnel')->name('personnel.')->group(function () {
        Route::prefix('production-calendar')->name('production-calendar.')->group(function () {
            Route::get('/{year}', [ProductionCalendarController::class, 'get'])->name('get');
        });
    });
});
