<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Bids\PurchaseController;
use App\Http\Controllers\Api\News\NewsController;
use App\Http\Controllers\Api\GosBaseWinnersController;
use App\Http\Controllers\Api\LogActivityUserController;
use App\Http\Controllers\Api\Users\PermissionController;
use App\Http\Controllers\Api\Entity\EntityController;

Route::group(['middleware' => 'auth:sanctum'], static function () {
    Route::get('entity/load', [EntityController::class, 'getEntityShortInfo']);
    Route::get('purchase/load', [PurchaseController::class, 'getPurchase']);

    Route::prefix('access')->group(function () {
        Route::get('/roles', [PermissionController::class, 'roleList']);
        Route::get('/permissions', [PermissionController::class, 'permissionList']);
        Route::get('/feature', [PermissionController::class, 'featureList']);
    });

    // region Работа с логами активности
    Route::prefix('logs')
        ->group(static function () {
            Route::get('/activity/users', [LogActivityUserController::class, 'index'])->middleware(['can:log-activity.read']);
        });
    // endregion


    // region Работа с логами активности
    Route::prefix('winners')
        ->group(static function () {
            Route::get('/', [GosBaseWinnersController::class, 'get']);
        });
    // endregion

    // region работа с новостями
    Route::prefix('news')
        ->group(static function () {
            Route::get('/actual', [NewsController::class, 'allActual']);
            Route::get('/images/{fileName}', [NewsController::class, 'image']);

            Route::get('/', [NewsController::class, 'index']);
            Route::post('/', [NewsController::class, 'store']);
            Route::get('/{news}', [NewsController::class, 'show'])->whereNumber(['news']);
            Route::delete('/{news}', [NewsController::class, 'delete'])->whereNumber(['news']);
        });
    // endregion
});
