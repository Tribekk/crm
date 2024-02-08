<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Agent\AgentController;
use App\Http\Controllers\Api\Agent\ClientAgentController;
use App\Http\Controllers\Api\Statistics\AgentStatisticController;

Route::prefix('auth/agent')
    ->group(static function () {
        Route::get('/', [ClientAgentController::class, 'show']);
        Route::post('/update', [ClientAgentController::class, 'update']);
    });

Route::prefix('agents')
    ->group(static function () {
        Route::get('/', [AgentController::class, 'index']);
        Route::post('/', [AgentController::class, 'create']);
        Route::get('/upcoming-birthdays', [AgentController::class, 'getUpcomingBirthdays']);
        Route::get('/group-by-status', [AgentController::class, 'groupByStatus']);
        Route::post('/statistics', [AgentStatisticController::class, 'getStatistics']);

        Route::prefix('{agent}')
            ->group(function () {
                Route::get('/', [AgentController::class, 'show']);
                Route::post('/', [AgentController::class, 'update']);
                Route::delete('/', [AgentController::class, 'delete']);
                Route::post('/blocked', [AgentController::class, 'toggleBlock']);
                Route::post('/status', [AgentController::class, 'updateStatus']);
                Route::post('/activity', [AgentController::class, 'updateActivity']);
                Route::get('/auth/token', [AgentController::class, 'getAuthToken']);
                Route::post('/manager/{manager}', [AgentController::class, 'changeManager']);
            });
    });
