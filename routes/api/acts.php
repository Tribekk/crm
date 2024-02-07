<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Acts\ActController;
use App\Http\Controllers\Api\Agent\AgentActController;

Route::prefix('auth/agent/acts')
    ->group(static function () {
        Route::post('/', [AgentActController::class, 'index']);
        Route::prefix('{agentAct}')
            ->group(function () {
                Route::get('generate', [AgentActController::class, 'generate']);
                Route::get('download', [AgentActController::class, 'download']);
                Route::post('upload', [AgentActController::class, 'upload']);
            });
    });

Route::prefix('acts')
    ->group(static function () {
        Route::post('/', [ActController::class, 'index']);
        Route::get('/months', [ActController::class, 'months']);
        // Route::post('/statistic', [ActController::class, 'statistic']);
        Route::get('accepted-status/{agentAct}', [ActController::class, 'toggleAccepted']);
        Route::get('paid-status/{agentAct}', [ActController::class, 'togglePaid']);
        Route::prefix('{agentAct}')
            ->group(function () {
                Route::get('generate', [ActController::class, 'generate']);
                Route::get('download', [ActController::class, 'download']);
                Route::post('upload', [ActController::class, 'upload']);
            });
    });
