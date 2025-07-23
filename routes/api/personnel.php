<?php

use App\Modules\Personnel\Http\Controllers\DepartmentIncomeController;
use App\Modules\Personnel\Http\Controllers\ProductionCalendarController;
use App\Modules\Personnel\Http\Controllers\SalaryController;
use App\Modules\Personnel\Http\Controllers\VacationController;
use App\Modules\Personnel\Http\Controllers\TimeSheetController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth:sanctum', 'auth.check']], static function () {
    Route::prefix('personnel')->name('personnel.')->group(function () {
        Route::prefix('production-calendar')->name('production-calendar.')->group(function () {
            Route::get('/today', [ProductionCalendarController::class, 'getByToday'])->name('get-by-today');
            Route::get('/{year}', [ProductionCalendarController::class, 'get'])->name('get');
        });
        Route::prefix('vacation')->name('vacation.')->group(function () {
            Route::get('/{year}/{month}', [VacationController::class, 'get'])->name('get')->middleware(['permissions:personnel.vacations.read']);
            Route::post('add', [VacationController::class, 'add'])->name('add')->middleware(['permissions:personnel.vacations.write']);
            Route::post('remove', [VacationController::class, 'remove'])->name('remove')->middleware(['permissions:personnel.vacations.write']);
        });
        Route::prefix('timesheet')->name('timesheet.')->group(function () {
            Route::get('/{year}/{month}', [TimeSheetController::class, 'get'])->name('get')->middleware(['permissions:personnel.timesheet.read']);
            Route::post('/', [TimeSheetController::class, 'update'])->name('update')->middleware(['permissions:personnel.timesheet.write']);
        });
        Route::prefix('salary')->name('salary.')->group(function () {
            Route::patch('/{salary}', [SalaryController::class, 'update'])->name('update')->middleware(['permissions:personnel.salary.write']);
        });
        Route::prefix('department-income')->name('department-income.')->group(function () {
            Route::patch('/{departmentIncome}', [DepartmentIncomeController::class, 'update'])->name('update');
        });
    });
});
