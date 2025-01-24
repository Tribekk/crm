<?php

use App\Http\Controllers\Api\Directory\DepartmentController;
use App\Http\Controllers\Api\Directory\OrganizationController;
use App\Http\Controllers\Api\Directory\TaskTypesController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth:sanctum', 'auth.check']], static function () {

    Route::get('organizations', [OrganizationController::class, 'index'])->name('organizations.index');
    Route::prefix('organizations')->name('organizations.')->group(function () {
        Route::post('/', [OrganizationController::class, 'create'])->name('create')->middleware(['can:directory.write']);
        Route::prefix('{organization}')->group(function () {
            Route::patch('/', [OrganizationController::class, 'update'])->name('update')->middleware(['can:directory.write']);
            Route::delete('/', [OrganizationController::class, 'delete'])->name('delete')->middleware(['can:directory.write']);
        });
    });

    Route::get('departments', [DepartmentController::class, 'index'])->name('departments.index');
    Route::prefix('department')->name('department.')->group(function () {
        Route::post('/', [DepartmentController::class, 'create'])->name('create')->middleware(['can:directory.write']);
        Route::prefix('{department}')->group(function () {
            Route::patch('/', [DepartmentController::class, 'update'])->name('update')->middleware(['can:directory.write']);
            Route::delete('/', [DepartmentController::class, 'delete'])->name('delete')->middleware(['can:directory.write']);
        });
    });

    Route::get('task-types', [TaskTypesController::class, 'index'])->name('task-types.index');
    Route::prefix('task-type')->name('task-type.')->group(function () {
        Route::post('', [TaskTypesController::class, 'create'])->name('create')->middleware(['can:directory.write']);
        Route::prefix('{taskType}')->group(function () {
            Route::patch('', [TaskTypesController::class, 'update'])->name('update')->middleware(['can:directory.write']);
            Route::delete('', [TaskTypesController::class, 'delete'])->name('delete')->middleware(['can:directory.write']);
        });
    });
});
