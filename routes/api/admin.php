<?php

use App\Http\Controllers\Api\Users\ManagerController;
use Illuminate\Support\Facades\Route;

// region Работа с кураторами
Route::prefix('managers')
    //->middleware(['user_type:admin'])
    ->group(static function () {
        Route::get('/', [ManagerController::class, 'index']);

        Route::prefix('{manager}')
            ->whereUuid(['manager'])
            ->group(function () {
                Route::get('/agents', [ManagerController::class, 'getAgents']);
            });
    });
//endregion
