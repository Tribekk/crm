<?php

use Illuminate\Support\Facades\Route;
use App\Modules\FileCloud\Http\Controllers\CompanyBasedController;

Route::group(['middleware' => ['auth:sanctum', 'auth.check']], static function () {
    Route::prefix('cloud')->name('cloud.')->group(function () {
        Route::prefix('company-based')->name('company-based.')->group(function () {
            Route::prefix('{department?}/{user?}/{company?}')->group(function () {
                Route::get('/', [CompanyBasedController::class, 'listContent'])->name('content.list');
            });
            Route::prefix('{department}/{user}/{company}')->group(function () {
                Route::prefix('folder')->group(function () {
                    Route::post('/', [CompanyBasedController::class, 'createDirectory'])->name('directory.create');
                });
                Route::post('/', [CompanyBasedController::class, 'createCompanyFolder'])->name('create');
                Route::post('{fileName}', [CompanyBasedController::class, 'uploadFile'])->name('file.put');
                Route::patch('{fileName}', [CompanyBasedController::class, 'renameFile'])->name('file.patch');
                Route::get('{fileName}', [CompanyBasedController::class, 'downloadFile'])->name('file.get');
                Route::delete('{fileName}', [CompanyBasedController::class, 'deleteFile'])->name('file.delete');
            });
            Route::prefix('copy')->name('copy.')->group(function () {
                Route::post('directory', [CompanyBasedController::class, 'copyDirectory'])->name('directory');
                Route::post('files', [CompanyBasedController::class, 'copyFiles'])->name('files');
            });
        });
    });
});
