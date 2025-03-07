<?php

use App\Modules\Personnel\Http\Controllers\ProductionCalendarController;
use App\Modules\Personnel\Http\Controllers\VacationController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth:sanctum', 'auth.check']], static function () {
    Route::prefix('personnel')->name('personnel.')->group(function () {
        Route::prefix('production-calendar')->name('production-calendar.')->group(function () {
            Route::get('/today', [ProductionCalendarController::class, 'getByToday'])->name('get-by-today');
            Route::get('/{year}', [ProductionCalendarController::class, 'get'])->name('get');
        });
        Route::prefix('vacation')->name('vacation.')->group(function () {
            Route::get('/{year}/{month}', [VacationController::class, 'get'])->name('get');
            Route::post('add', [VacationController::class, 'add'])->name('add')->middleware(['can:personnel.vacations.write']);
            Route::post('remove', [VacationController::class, 'remove'])->name('remove')->middleware(['can:personnel.vacations.write']);
        });
    });
});
