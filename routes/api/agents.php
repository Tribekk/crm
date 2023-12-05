<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Agent\AgentController;
use App\Http\Controllers\Api\Agent\ClientAgentController;
use App\Http\Controllers\Api\Agent\AgentDocumentController;
use App\Http\Controllers\Api\Agent\ClientAgentDocumentController;
use App\Http\Controllers\Api\Statistics\AgentStatisticController;

\Illuminate\Support\Facades\Auth::user();
Route::prefix('auth/agent')
    /*->middleware(['user_type:agent'])*/
    ->group(static function () {
        Route::get('/', [ClientAgentController::class, 'show']);
        Route::post('/update', [ClientAgentController::class, 'update']);
        Route::prefix('documents')->group(function () {
            Route::get('/', [ClientAgentDocumentController::class, 'index']);
            Route::get('/generate', [ClientAgentDocumentController::class, 'generate']);
            Route::get('/download', [ClientAgentDocumentController::class, 'download']);
            Route::post('/upload', [ClientAgentDocumentController::class, 'upload']);
            Route::get('/code', [ClientAgentDocumentController::class, 'code']);
            Route::post('/saveSigned', [ClientAgentDocumentController::class, 'saveSignedDocuments']);
        });
    });


// region Работа с агентами
Route::prefix('agents')
    /*->middleware(['user_type:admin'])*/
    ->group(static function () {
        Route::get('/', [AgentController::class, 'index']);//->middleware(['can:agents.read']);
        Route::post('/', [AgentController::class, 'create']);//->middleware(['can:agents.read']);
        Route::get('/upcoming-birthdays', [AgentController::class, 'getUpcomingBirthdays']);
        Route::get('/group-by-status', [AgentController::class, 'groupByStatus']);//->middleware(['can:agents.read']);
        Route::prefix('search')->group(function () {
            Route::get('by-name', [AgentController::class, 'searchByName']);//->middleware(['can:agents.read']);
        });

        Route::post('/statistics', [AgentStatisticController::class, 'getStatistics']);//->middleware(['can:agents.read']);

        Route::prefix('{agent}')
            /*->middleware(['can:view,agent'])*/
            /*->whereNumber('agent')*/
            ->group(function () {
                Route::get('/', [AgentController::class, 'show']);
                Route::post('/', [AgentController::class, 'update']);//->middleware(['can:update,agent']);
                Route::delete('/', [AgentController::class, 'delete']);//->middleware(['can:delete,agent', 'can:agents.delete']);
                Route::get('/rate', [AgentController::class, 'getRate']);
                Route::get('/tags', [AgentController::class, 'getAgentTags']);//->middleware(['can:agents.read']);
                Route::post('/rate', [AgentController::class, 'setRate']);//->middleware(['can:update,agent']);
                Route::delete('/rate', [AgentController::class, 'deleteRate']);//->middleware(['can:update,agent']);
                Route::post('/blocked', [AgentController::class, 'toggleBlock']);//->middleware(['can:update,agent']);
                Route::post('/check-act-ecp', [AgentController::class, 'toggleCheckEcpWhenActSigning']);//->middleware(['can:update,agent']);
                Route::post('/status', [AgentController::class, 'updateStatus']);//->middleware(['can:update,agent', 'can:agents.change-status']);
                Route::post('/activity', [AgentController::class, 'updateActivity']);//->middleware(['can:update,agent', 'can:agents.change-status']);
                Route::post('/priority-status', [AgentController::class, 'updateAgentPriorityStatus']);//->middleware(['can:update,agent', 'can:agents.change-status']);
                Route::get('/auth/token', [AgentController::class, 'getAuthToken']);//->middleware(['can:view,agent', 'can:users.auth']);
                Route::post('/manager/{manager}', [AgentController::class, 'changeManager']);//->middleware(['can:agents.update', 'can:agents.change-curator']);

                Route::get('/documents', [AgentDocumentController::class, 'index']);
                Route::get('/documents/generate', [AgentDocumentController::class, 'generate']);
                Route::get('/documents/download', [AgentDocumentController::class, 'download']);
                Route::post('/documents/upload', [AgentDocumentController::class, 'upload']);
            });
    });
// endregion
