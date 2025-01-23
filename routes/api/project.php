<?php

use App\Http\Controllers\Api\MetricsController;
use Illuminate\Support\Facades\Route;


Route::group(['middleware' => ['auth:sanctum', 'auth.check']], static function () {
    Route::prefix('metrics')
        ->group(static function () {
            Route::get('yandex', [MetricsController::class, 'getYandexMetrics']);
        });
});
