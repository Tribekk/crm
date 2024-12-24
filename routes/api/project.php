<?php

use App\Http\Controllers\Api\Project\MetricsController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Project\ProjectController;


Route::group(['middleware' => ['auth:sanctum', 'auth.check']], static function () {
    Route::prefix('project')
        ->group(static function () {
            Route::post('/', [ProjectController::class, 'productList']);
        });

    Route::prefix('metrics')
        ->group(static function () {
            Route::get('yandex', [MetricsController::class, 'getYandexMetrics']);
        });
});
