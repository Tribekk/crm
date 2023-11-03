<?php

use App\Http\Controllers\Api\Bids\BidScoringController;
use App\Http\Controllers\Api\Bids\BidStatusController;
use App\Http\Controllers\Api\Bids\DiscussionController;
use App\Http\Controllers\Api\Bids\DocumentController;
use App\Http\Controllers\Api\Bids\DocumentsPackageController;
use App\Http\Controllers\Api\Bids\ModelNotesController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Bids\BidController;
use App\Http\Controllers\Api\Bids\StoreController;
use App\Http\Controllers\Api\Bids\SectionsController;
use App\Http\Controllers\Api\Bids\AnketaSchemaController;


Route::group(['middleware' => 'auth:sanctum'], static function () {
    Route::prefix('bids')
        ->group(static function () {
            Route::post('/', [BidController::class, 'index']);
            Route::post('/create', [StoreController::class, 'store']);//->middleware(['can:create-bid']);

            Route::prefix('{bid}')
                //->middleware(['can:accessToBid,bid', 'bid-log', 'over-activity:20'])
                ->group(function () {
                    Route::get('/', [BidController::class, 'show']);
                    Route::post('favorite', [BidController::class, 'turnFavorite']);
                    Route::get('scoring', [BidScoringController::class, 'score']);

                    Route::prefix('sections')
                        ->group(function () {
                            /** Получение информации о статусах секцкий заявки */
                            Route::get('states-list', [SectionsController::class, 'getStatesList']);
                        });

                    Route::prefix('status')
                        ->group(function () {
                            Route::post('decline', [BidStatusController::class, 'decline']);
                            Route::post('not-actual', [BidStatusController::class, 'notActual']);
                        });

                    Route::prefix('schema')
                        ->group(function () {
                            Route::get('questionnaire-fields', [AnketaSchemaController::class, 'getQuestionnaireFields']);
                            Route::get('balances-fields', [AnketaSchemaController::class, 'getBalancesFields']);
                        });

                    /** Комментарии по заявке */
                    Route::prefix('comments')->group(function () {
                        Route::get('/', [ModelNotesController::class, 'index']);
                        Route::get('get-last-comment', [ModelNotesController::class, 'getLastComment']);
                        Route::get('/count', [ModelNotesController::class, 'getCount']);
                        Route::post('/', [ModelNotesController::class, 'create']);
                    });

                    Route::prefix('documents')
                        ->group(function () {
                            Route::prefix('questionnaire')->name('questionnaire.')->group(function () {
                                Route::get('package', [DocumentsPackageController::class, 'getQuestionnairePackage']);
                                Route::post('upload', [DocumentController::class, 'uploadQuestionnaireDocument']);//->can('uploadQuestionnaireDocument,bid');
                            });
                        });
                    Route::prefix('discussion')->name('discussion.')->group(function () {
                        Route::get('/', [DiscussionController::class, 'getDiscussion'])->name('get-discussion');
                        Route::get('/file', [DiscussionController::class, 'downloadFile'])->name('download-file');
                        Route::post('/', [DiscussionController::class, 'postMessage'])->name('post-message');
                        Route::post('/read', [DiscussionController::class, 'readChat'])->name('read-chat');

                        Route::prefix('ecp')->name('ecp.')->group(function () {
                            Route::get('/signing-info', [DiscussionController::class, 'getSigningInfo'])->name('get-is-signing-flag');
                            Route::get('/base64-documents', [DiscussionController::class, 'getBase64Documents'])->name('get-base64-documents');
                            Route::post('/save-signed-documents', [DiscussionController::class, 'saveSignedDocuments'])->name('save-signed-documents');
                            Route::delete('/signing-message', [DiscussionController::class, 'deleteSigningMessage'])->name('delete-signing-message');
                        });
                    });
                });
        });
});
