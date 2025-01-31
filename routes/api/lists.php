<?php

use App\Http\Controllers\Api\List\DocumentGeneratorListController;
use App\Http\Controllers\Api\List\DocumentObjectListController;
use App\Http\Controllers\Api\List\DocumentTypeListController;
use App\Http\Controllers\Api\List\OpfListController;
use Illuminate\Support\Facades\Route;

Route::prefix('list')->name('list.')->group(function () {
    Route::get('document-types', [DocumentTypeListController::class, 'index'])->name('document-types.index');
    Route::get('document-objects', [DocumentObjectListController::class, 'index'])->name('document-objects.index');
    Route::get('document-generators', [DocumentGeneratorListController::class, 'index'])->name('document-generators.index');
    Route::get('opf', [OpfListController::class, 'index'])->name('opf.index');
});
