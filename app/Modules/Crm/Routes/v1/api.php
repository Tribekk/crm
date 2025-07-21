<?php

use App\Modules\Crm\Modules\Base\Http\Controllers\SearchEngineController;
use App\Modules\Crm\Modules\Bid\Http\Controllers\DealBidController;
use App\Modules\Crm\Modules\Boards\Http\Controllers\BoardController;
use App\Modules\Crm\Modules\Company\Http\Controllers\CompanyCommentController;
use App\Modules\Crm\Modules\Company\Http\Controllers\CompanyController;
use App\Modules\Crm\Modules\Deal\Http\Controllers\DealAccountingDocumentController;
use App\Modules\Crm\Modules\Deal\Http\Controllers\DealCommentController;
use App\Modules\Crm\Modules\Deal\Http\Controllers\DealController;
use App\Modules\Crm\Modules\Document\Http\Controllers\AccountingDocumentController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth:sanctum', 'auth.check']], static function () {

    Route::prefix('search')->group(function () {
        Route::get('/', [SearchEngineController::class, 'index'])->name('crm.search');
    });

    Route::prefix('companies')->group(function () {
        Route::get('/', [CompanyController::class, 'list'])->name('crm.companies.list');
        Route::get('search', [CompanyController::class, 'search'])->name('crm.companies.search');
    });

    Route::prefix('company')->group(static function () {
        Route::post('/', [CompanyController::class, 'store'])->name('crm.company.store')->middleware(['permissions:company.write']);
        Route::prefix('{company}')->middleware(['access-to-company'])->name('crm.company.')->group(static function () {
            Route::get('/', [CompanyController::class, 'show'])->name('show');
            Route::patch('/', [CompanyController::class, 'update'])->name('update')->middleware(['permissions:company.write']);
            Route::delete('/', [CompanyController::class, 'deleteCompany'])->name('destroy')->middleware(['permissions:company.write']);
            Route::get('deals', [CompanyController::class, 'getDeals'])->name('company-deals');
            Route::get('statistics', [CompanyController::class, 'statistics'])->name('company-statistics');
            Route::post('task', [CompanyController::class, 'createTask'])->name('create-task')->middleware(['permissions:task.write']);
            Route::prefix('comments')->name('crm.company.comments.')->group(static function () {
                Route::post('/', [CompanyCommentController::class, 'store'])->name('company-comment-create')->middleware(['permissions:company.write']);
            });
        });
    });

    Route::prefix('boards')->group(static function () {
        Route::get('/', [BoardController::class, 'list'])->name('crm.boards.list');
        Route::get('states', [BoardController::class, 'listStates'])->name('crm.boards.states');
        Route::get('verbose', [BoardController::class, 'listVerbose'])->name('crm.boards.list-verbose');
    });

    Route::prefix('board')->group(static function () {
        Route::prefix('{board}')->group(static function () {
            Route::get('/', [BoardController::class, 'show'])->name('crm.board.show');
        });
    });

    Route::prefix('deals')->group(static function () {
        Route::get('/', [DealController::class, 'index'])->name('crm.deals.index');
        Route::get('/cursor', [DealController::class, 'cursor'])->name('crm.deals.cursor');
        Route::get('/years', [DealController::class, 'years'])->name('crm.deals.years');
    });

    Route::prefix('deal')->name('crm.deal.')->group(static function () {
        Route::post('/', [DealController::class, 'createDeal'])->name('store')->middleware(['permissions:deal.write']);
        Route::prefix('{deal}')->middleware(['access-to-deal'])->group(static function () {
            Route::get('/', [DealController::class, 'show'])->name('show');
            Route::get('recalculate', [DealController::class, 'recalculate'])->name('recalculate')->middleware(['permissions:deal.write']);
            Route::get('related', [DealController::class, 'related'])->name('related');
            Route::get('statistics', [DealController::class, 'statistics'])->name('statistics');
            Route::get('mails', [DealController::class, 'mails'])->name('mails');
            Route::get('mails/attachment/{attachment}', [DealController::class, 'downloadMailAttachment'])->name('download-mail-attachment');
            Route::get('calls', [DealController::class, 'calls'])->name('calls');
            Route::get('calls/audio/{call}', [DealController::class, 'getAudio'])->name('calls-audio');
            Route::post('state', [DealController::class, 'changeState'])->name('change-state')->middleware(['permissions:deal.write']);
            Route::post('task', [DealController::class, 'createTask'])->name('create-task')->middleware(['permissions:task.write']);

            Route::prefix('comments')->name('crm.deal.comments.')->group(static function () {
                Route::get('/', [DealCommentController::class, 'index'])->name('deal-comments');
                Route::post('/', [DealCommentController::class, 'store'])->name('deal-comment-create')->middleware(['permissions:deal.write']);
                Route::prefix('/{comment}')->middleware(['access-to-deal'])->group(static function () {
                    Route::put('/', [DealCommentController::class, 'update'])->name('deal-comment-update')->middleware(['permissions:deal.write']);
                    Route::post('/upload', [DealCommentController::class, 'upload'])->name('deal-comment-upload')->middleware(['permissions:deal.write']);
                    Route::get('/files/{file}', [DealCommentController::class, 'download'])->name('deal-comment-file');
                    Route::delete('/files/{file}', [DealCommentController::class, 'deleteFile'])->name('deal-comment-file-delete')->middleware(['permissions:deal.write']);
                });
            });

            Route::prefix('attachments')->name('attachments.')->group(static function () {
                Route::get('/', [DealController::class, 'getAttachments'])->name('get');
                Route::post('/', [DealController::class, 'addAttachments'])->name('add')->middleware(['permissions:deal.write']);
                Route::post('from-cloud', [DealController::class, 'addAttachmentFromCloud'])->name('add.from-cloud')->middleware(['permissions:deal.write']);
                Route::post('delete', [DealController::class, 'deleteAttachments'])->name('delete')->middleware(['permissions:deal.write']);
                Route::get('{attachment}', [DealController::class, 'download'])->name('download');
            });
            Route::prefix('accounting-documents')->name('accounting-documents.')->group(static function () {
                Route::get('/', [DealAccountingDocumentController::class, 'index'])->name('list');
                Route::post('/', [DealAccountingDocumentController::class, 'upload'])->name('upload')->middleware(['permissions:deal.write']);
                Route::get('{document}', [DealAccountingDocumentController::class, 'download'])->name('download');
                Route::put('{document}', [DealAccountingDocumentController::class, 'generate'])->name('generate')->middleware(['permissions:deal.write']);
                Route::put('document/{document}', [DealAccountingDocumentController::class, 'generateByDocument'])->name('generate-by-document')->middleware(['permissions:deal.write']);
                Route::delete('{document}', [DealAccountingDocumentController::class, 'delete'])->name('delete')->middleware(['permissions:deal.write']);
            });
            Route::delete('/', [DealController::class, 'deleteDeal'])->name('destroy')->middleware(['permissions:deal.delete']);
            Route::patch('/', [DealController::class, 'updateDeal'])->name('update')->middleware(['permissions:deal.write']);
            Route::get('bids', [DealBidController::class, 'get'])->name('bids.get');
            Route::post('bids', [DealBidController::class, 'create'])->name('bids.create')->middleware(['permissions:deal.write']);
        });
    });

    Route::prefix('bid')->name('crm.deal.')->group(static function () {
        Route::post('status-change', [DealBidController::class, 'statusChange'])->name('bids.status-change');
    });

    Route::prefix('accounting-documents')->group(function () {
        Route::get('/', [AccountingDocumentController::class, 'list'])->name('crm.accounting-documents');
    });
});
