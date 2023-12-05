<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Acts\ActController;
use App\Http\Controllers\Api\Agent\AgentActController;

// region Работа с актами
Route::prefix('auth/agent/acts')
    ->group(static function () {
        Route::post('/', [AgentActController::class, 'index'])->middleware(['user_type:agent']);
        Route::prefix('{agentAct}')
            ->middleware(['can:view,agentAct'])
            ->whereNumber('agentAct')
            ->group(function () {
                Route::get('download', [AgentActController::class, 'download']);
                Route::get('download-signed', [AgentActController::class, 'downloadSig']);
                Route::get('download-invoice', [AgentActController::class, 'downloadInvoice']);
                Route::get('download-payment-invoice', [AgentActController::class, 'downloadPaymentInvoice']);
                Route::get('base64', [AgentActController::class, 'getBase64']);
                Route::post('signature', [AgentActController::class, 'saveSigned']);
            });
    });

Route::prefix('acts')
    /*->middleware(['user_type:admin', 'can:agent-acts.read'])*/
    ->group(static function () {
        Route::post('/', [ActController::class, 'index']);
        Route::post('/statistic', [ActController::class, 'statistic']);
        Route::post('/paid-status/{agentAct}', [ActController::class, 'updatePaid'])->middleware(['can:agent-acts.update-paid']);
        Route::post('/generate/range', [ActController::class, 'generateByFilter'])->middleware(['can:agent-acts.generate-range']);
        Route::post('/hide', [ActController::class, 'hideMonthFromAgents'])->middleware(['can:agent-acts.hide-month']);

        Route::prefix('{agentAct}')
            ->whereNumber('agentAct')
            ->group(function () {
                Route::post('/refresh', [ActController::class, 'refreshActDocuments'])->middleware(['can:agent-acts.refresh-act']);
                Route::post('/refresh-act', [ActController::class, 'refreshActDocuments'])->middleware(['can:agent-acts.refresh-act']);
                Route::post('/refresh-invoice', [ActController::class, 'refreshInvoiceDocuments'])->middleware(['can:agent-acts.refresh-act']);
                Route::post('/refresh-payment-invoice', [ActController::class, 'refreshPaymentInvoice'])->middleware(['can:agent-acts.refresh-act']);

                Route::get('download', [ActController::class, 'download']);
                Route::get('download-signed', [ActController::class, 'downloadSig']);
                Route::get('download-invoice', [ActController::class, 'downloadInvoice']);
                Route::get('download-payment-invoice', [ActController::class, 'downloadPaymentInvoice']);
                Route::get('base64', [ActController::class, 'getBase64'])->middleware(['can:agent-acts.sign']);
                Route::post('signature', [ActController::class, 'saveSigned'])->middleware(['can:agent-acts.sign']);
            });


        // TODO: updateCommission updateBidCount updateBidSum УДАЛИТЬ ПОСЛЕ ИЗМЕНЕНИЙ НА ФРОНТЕ
        Route::prefix('update')
            ->middleware(['can:agent-acts.update-commission'])
            ->group(function () {
                Route::post('commission/{agentAct}', [ActController::class, 'updateCommission']);
                Route::post('bid-count/{agentAct}', [ActController::class, 'updateBidCount']);
                Route::post('bid-sum/{agentAct}', [ActController::class, 'updateBidSum']);
            });

        Route::prefix('upload')->group(function () {
            Route::post('act/{agent_act}', [ActController::class, 'uploadAct'])->middleware(['can:agent-acts.update']);
            Route::post('payment-invoice/{agent_act}', [ActController::class, 'uploadPaymentInvoice'])->middleware(['can:agent-acts.update']);
            Route::post('invoice/{agent_act}', [ActController::class, 'uploadInvoice'])->middleware(['can:agent-acts.update']);
        });

        Route::post('create', [ActController::class, 'createAct'])->middleware(['can:agent-acts.update']);

    });
// endregion
