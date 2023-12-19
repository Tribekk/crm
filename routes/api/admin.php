<?php

use App\Http\Controllers\Api\DirectoriesController;
use App\Http\Controllers\Api\Users\ManagerController;
use Illuminate\Support\Facades\Route;

Route::get('directories', [DirectoriesController::class, 'index']);

Route::prefix('managers')
    ->group(static function () {
        Route::get('/', [ManagerController::class, 'index']);
        Route::prefix('{manager}')
            ->whereUuid(['manager'])
            ->group(function () {
                Route::get('/agents', [ManagerController::class, 'getAgents']);
            });
    });
