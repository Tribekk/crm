<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Acts\ActController;
use App\Http\Controllers\Api\Agent\AgentActController;

Route::prefix('auth/agent/acts')
    ->group(static function () {
        Route::post('/', [AgentActController::class, 'index'])->middleware(['user_type:agent']);
        Route::prefix('{agentAct}')
            ->middleware(['can:view,agentAct'])
            ->whereNumber('agentAct')
            ->group(function () {
                Route::get('download', [AgentActController::class, 'download']);
            });
    });

Route::prefix('acts')
    ->group(static function () {
        Route::post('/', [ActController::class, 'index']);
        Route::post('/statistic', [ActController::class, 'statistic']);
        Route::post('/paid-status/{agentAct}', [ActController::class, 'updatePaid'])->middleware(['can:agent-acts.update-paid']);
        Route::prefix('{agentAct}')
            ->whereNumber('agentAct')
            ->group(function () {
                Route::post('/refresh-act', [ActController::class, 'refreshActDocuments'])->middleware(['can:agent-acts.refresh-act']);
                Route::get('download', [ActController::class, 'download']);
            });

        Route::prefix('upload')->group(function () {
            Route::post('act/{agent_act}', [ActController::class, 'uploadAct'])->middleware(['can:agent-acts.update']);
        });
    });
