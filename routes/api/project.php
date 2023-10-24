<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Project\ProjectController;


Route::group(['middleware' => 'auth:sanctum'], static function () {
    Route::prefix('project')
        ->group(static function () {
            Route::post('/', [ProjectController::class, 'productList']);
        });
});
