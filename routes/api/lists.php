<?php

use App\Http\Controllers\Api\List\DealProductPurposeListController;
use App\Http\Controllers\Api\List\DocumentGeneratorListController;
use App\Http\Controllers\Api\List\DocumentGeneratorMethodListController;
use App\Http\Controllers\Api\List\DocumentObjectListController;
use App\Http\Controllers\Api\List\DocumentPackageListController;
use App\Http\Controllers\Api\List\DocumentTypeListController;
use App\Http\Controllers\Api\List\NotificationController;
use App\Http\Controllers\Api\List\OpfListController;
use App\Http\Controllers\Api\List\TimeSheetTypeController;
use Illuminate\Support\Facades\Route;

Route::prefix('list')->name('list.')->group(function () {
    Route::get('document-types', [DocumentTypeListController::class, 'index'])->name('document-types.index');
    Route::get('document-objects', [DocumentObjectListController::class, 'index'])->name('document-objects.index');
    Route::get('document-generators', [DocumentGeneratorListController::class, 'index'])->name('document-generators.index');
    Route::get('document-generator-methods', [DocumentGeneratorMethodListController::class, 'index'])->name('document-generator-methods.index');
    Route::get('document-packages', [DocumentPackageListController::class, 'index'])->name('document-packages.index');
    Route::get('opf', [OpfListController::class, 'index'])->name('opf.index');
    Route::get('deal-product-purpose', [DealProductPurposeListController::class, 'index'])->name('deal-product-purpose.index');
    Route::get('timesheet-type', [TimeSheetTypeController::class, 'index'])->name('timesheet-type.index');
    Route::get('notification', [NotificationController::class, 'index'])->name('notification.index');
});
