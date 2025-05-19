<?php

use App\Http\Controllers\Api\Directory\DepartmentController;
use App\Http\Controllers\Api\Directory\DocumentController;
use App\Http\Controllers\Api\Directory\DocumentGeneratorController;
use App\Http\Controllers\Api\Directory\OrganizationController;
use App\Http\Controllers\Api\Directory\PositionController;
use App\Http\Controllers\Api\Directory\TaskTypesController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth:sanctum', 'auth.check']], static function () {

    Route::get('organizations', [OrganizationController::class, 'index'])->name('organizations.index');
    Route::prefix('organizations')->name('organizations.')->group(function () {
        Route::post('/', [OrganizationController::class, 'create'])->name('create')->middleware(['permissions:directory.write']);
        Route::prefix('{organization}')->group(function () {
            Route::patch('/', [OrganizationController::class, 'update'])->name('update')->middleware(['permissions:directory.write']);
            Route::delete('/', [OrganizationController::class, 'delete'])->name('delete')->middleware(['permissions:directory.write']);
        });
    });

    Route::get('departments', [DepartmentController::class, 'index'])->name('departments.index');
    Route::prefix('department')->name('department.')->group(function () {
        Route::post('/', [DepartmentController::class, 'create'])->name('create')->middleware(['permissions:directory.write']);
        Route::prefix('{department}')->group(function () {
            Route::patch('/', [DepartmentController::class, 'update'])->name('update')->middleware(['permissions:directory.write']);
            Route::delete('/', [DepartmentController::class, 'delete'])->name('delete')->middleware(['permissions:directory.write']);
        });
    });

    Route::get('positions', [PositionController::class, 'index'])->name('positions.index');
    Route::prefix('position')->name('position.')->group(function () {
        Route::post('/', [PositionController::class, 'create'])->name('create')->middleware(['permissions:directory.write']);
        Route::prefix('{position}')->group(function () {
            Route::patch('/', [PositionController::class, 'update'])->name('update')->middleware(['permissions:directory.write']);
            Route::delete('/', [PositionController::class, 'delete'])->name('delete')->middleware(['permissions:directory.write']);
        });
    });

    Route::get('task-types', [TaskTypesController::class, 'index'])->name('task-types.index');
    Route::prefix('task-type')->name('task-type.')->group(function () {
        Route::post('', [TaskTypesController::class, 'create'])->name('create')->middleware(['permissions:directory.write']);
        Route::prefix('{taskType}')->group(function () {
            Route::patch('', [TaskTypesController::class, 'update'])->name('update')->middleware(['permissions:directory.write']);
            Route::delete('', [TaskTypesController::class, 'delete'])->name('delete')->middleware(['permissions:directory.write']);
        });
    });

    Route::get('documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::prefix('documents')->name('documents.')->group(function () {
        Route::post('/', [DocumentController::class, 'create'])->name('create')->middleware(['permissions:directory.write']);
        Route::post('/priority', [DocumentController::class, 'priority'])->name('priority')->middleware(['permissions:directory.write']);
        Route::prefix('{document}')->group(function () {
            Route::get('/', [DocumentController::class, 'get'])->name('get')->middleware(['permissions:directory.read']);
            Route::patch('/', [DocumentController::class, 'update'])->name('update')->middleware(['permissions:directory.write']);
            Route::delete('/', [DocumentController::class, 'delete'])->name('delete')->middleware(['permissions:directory.write']);
        });
    });

    Route::get('document-generators/{document}', [DocumentGeneratorController::class, 'index'])->name('document-generators.index');
    Route::patch('document-generators', [DocumentGeneratorController::class, 'update'])->name('document-generators.update');
    Route::post('document-generators/upload', [DocumentGeneratorController::class, 'upload'])->name('document-generators.download');
    Route::get('document-generators/{generator}/download', [DocumentGeneratorController::class, 'download'])->name('document-generators.download');
});
