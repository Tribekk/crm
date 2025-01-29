<?php

use App\Http\Controllers\Api\Directory\DepartmentController;
use App\Http\Controllers\Api\Directory\OrganizationController;
use App\Http\Controllers\Api\Directory\TaskTypesController;
use App\Http\Controllers\Api\List\DocumentObjectListController;
use App\Http\Controllers\Api\List\DocumentTypeListController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth:sanctum', 'auth.check']], static function () {
    Route::get('document-types', [DocumentTypeListController::class, 'index'])->name('document-types.index');
    Route::get('document-objects', [DocumentObjectListController::class, 'index'])->name('document-objects.index');
});
