<?php

use App\Http\Controllers\Api\Bids\BidExtendedController;
use App\Http\Controllers\Api\Bids\BidHistoryController;
use App\Http\Controllers\Api\Bids\BidScoringController;
use App\Http\Controllers\Api\Bids\BidStatusController;
use App\Http\Controllers\Api\Bids\DiscussionController;
use App\Http\Controllers\Api\Bids\DocumentController;
use App\Http\Controllers\Api\Bids\DocumentsPackageController;
use App\Http\Controllers\Api\Bids\ModelNotesController;
use App\Http\Controllers\Api\Bids\UrgencyController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Bids\BidController;
use App\Http\Controllers\Api\Bids\StoreController;
use App\Http\Controllers\Api\Bids\SectionsController;
use App\Http\Controllers\Api\Bids\AnketaSchemaController;


Route::group(['middleware' => 'auth:sanctum'], static function () {
    Route::prefix('bids')
        ->group(static function () {
            Route::post('/', [BidController::class, 'index']);
            Route::post('/create', [StoreController::class, 'store']);

            /** Запросы для списка заявок */
            Route::post('/comments', [ModelNotesController::class, 'getByBids']);
            Route::post('/discussion', [DiscussionController::class, 'getByBids']);

            Route::prefix('{bid}')
                ->group(function () {
                    Route::get('/', [BidController::class, 'show']);
                    Route::post('/', [BidController::class, 'save']);
                    Route::post('manager', [BidController::class, 'changeManager']);
                    Route::post('agent', [BidController::class, 'changeAgent']);

                    Route::post('favorite', [BidController::class, 'turnFavorite']);
                    Route::get('scoring', [BidScoringController::class, 'score']);
                    Route::get('verify', [BidExtendedController::class, 'verificationPassed']);
                    Route::get('history', [BidHistoryController::class, 'getBidHistory']);

                    Route::post('urgency-level', [UrgencyController::class, 'update']);

                    Route::prefix('sections')
                        ->group(function () {
                            /** Получение информации о статусах секцкий заявки */
                            Route::get('states-list', [SectionsController::class, 'getStatesList']);
                        });

                    Route::prefix('status')
                        ->group(function () {
                            Route::post('decline', [BidStatusController::class, 'decline']);
                            Route::post('review', [BidStatusController::class, 'review']);
                            Route::post('proposal-preparation', [BidStatusController::class, 'proposalPreparation']);
                            Route::post('proposal-sent', [BidStatusController::class, 'proposalSent']);
                            Route::post('proposal-accepted', [BidStatusController::class, 'proposalAccepted']);
                            Route::post('released', [BidStatusController::class, 'released']);
                            Route::post('return-to-rework', [BidStatusController::class, 'returnToRework']);
                            Route::post('not-actual', [BidStatusController::class, 'notActual']);
                            // Route::post('hit-the-road', [BidStatusController::class, 'hitTheRoad']); //->can('passToBank,bid');
                        });

                    Route::prefix('travel')->name('travel.')->group(function () {
                        Route::post('pass-to-bank', [BidStatusController::class, 'passToBank'])->name('pass-to-bank'); //->can('passToBank,bid');
//                        Route::post('return-from-rework', [BidController::class, 'returnFromRework'])->name('return-from-rework')->can('passToBank,bid');
//                        Route::post('return-to-draft', [BidController::class, 'returnToDraft'])->name('return-to-draft')->can('returnToDraft,bid');
//                        Route::post('return-for-approval', [BidController::class, 'returnForApproval'])->name('return-for-approval');
//                        Route::post('obtain-auto-offer', [BidController::class, 'obtainAutoOffer'])->name('obtain-auto-offer')->can('obtainAutoOffer,bid');
//                        Route::post('pass-to-bank-with-signature', [BidController::class, 'passToBankWithSignature']);//->can('passToBank,bid');
//                        Route::post('pass-to-review-from-rework', [BidController::class, 'passToReviewFromRework'])->can('passToReviewFromRework,bid');
//                        Route::post('accept-offer', [BidController::class, 'acceptOffer'])->name('accept-offer')->can('acceptOffer,bid');
//                        Route::post('accept-offer-with-signature', [BidController::class, 'acceptOfferWithSignature'])->can('acceptOffer,bid');
//                        Route::post('propose-project', [BidController::class, 'proposeProject'])->name('propose-project')->can('proposeProject,bid');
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
                            Route::get('download', [DocumentController::class, 'downloadDocument']);
                            Route::post('upload', [DocumentController::class, 'upload']);
                            Route::prefix('questionnaire')->name('questionnaire.')->group(function () {
                                Route::get('package', [DocumentsPackageController::class, 'getQuestionnairePackage']);
                            });
                            Route::prefix('offer')->name('offer.')->group(function () {
                                Route::get('package', [DocumentsPackageController::class, 'getOfferPackage']);
                            });
                            Route::prefix('issue')->name('issue.')->group(function () {
                                Route::get('package', [DocumentsPackageController::class, 'getIssuePackage']);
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
