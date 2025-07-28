<?php

use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\Agent\AgentController;
use App\Http\Controllers\Api\BankSearchController;
use App\Http\Controllers\Api\Broker\CompaniesController;
use App\Http\Controllers\Api\Broker\WinnersController;
use App\Http\Controllers\Api\Comment\CommentFileController;
use App\Http\Controllers\Api\CompanySearchController;
use App\Http\Controllers\Api\Contact\ContactController;
use App\Http\Controllers\Api\LogActivityUserController;
use App\Http\Controllers\Api\PurchaseSearchController;
use App\Http\Controllers\Api\User\PermissionController;
use App\Http\Controllers\Api\User\RoleController;
use App\Modules\History\Http\Controllers\CompanyHistoryController;
use App\Modules\History\Http\Controllers\DealHistoryController;
use App\Modules\History\Http\Controllers\TaskHistoryController;
use App\Modules\Tasks\Http\Controllers\TaskCommentController;
use App\Modules\Tasks\Http\Controllers\TaskController;
use App\Modules\Tasks\Http\Controllers\TaskStatusController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth:sanctum', 'auth.check']], static function () {

    Route::get('bank/search/{bik}', [BankSearchController::class, 'search']);
    Route::get('company/search/{inn}', [CompanySearchController::class, 'search']);
    Route::get('company/egrul/{inn}', [CompanySearchController::class, 'egrul']);
    Route::get('company/{entity}/broker', [CompanySearchController::class, 'brokerByEntity']);
    Route::get('company/broker/{id}', [CompanySearchController::class, 'broker']);
    Route::post('purchase/search', [PurchaseSearchController::class, 'search']);

    Route::prefix('roles')->middleware(['permissions:role.read'])
        ->group(static function () {
            Route::get('/', [RoleController::class, 'index']);
            Route::post('/', [RoleController::class, 'store'])->middleware(['permissions:role.write']);
            Route::prefix('{role}')->name('role.')->group(function () {
                Route::get('/', [RoleController::class, 'get'])->name('get');
                Route::put('/', [RoleController::class, 'update'])->name('update')->middleware(['permissions:role.write']);
                Route::delete('/', [RoleController::class, 'destroy'])->name('destroy')->middleware(['permissions:role.write']);
            });
        });

    Route::prefix('access')->group(function () {
        Route::get('/permissions', [PermissionController::class, 'permissionList']);
    });

    Route::prefix('logs')->middleware(['permissions:history'])
        ->group(static function () {
            Route::get('/activity/users', [LogActivityUserController::class, 'index']);
        });

    Route::prefix('dadata')->group(function () {
        Route::post('format-dadata-to-address', [AddressController::class, 'formatDaDataAddress']);

        Route::prefix('clean')->group(function () {
            Route::get('address', [AddressController::class, 'getCleanAddress']);
        });

        Route::prefix('suggest')
            ->group(function () {
                Route::get('address', [AddressController::class, 'getAddressSuggestions']);
                Route::get('fms-unit', [AddressController::class, 'getFmsUnitSuggestions']);
            });
    });

    Route::prefix('contacts')
        ->group(static function () {
            Route::get('/', [ContactController::class, 'index']);
            Route::post('/', [ContactController::class, 'store'])->middleware(['permissions:company.write']);
            Route::prefix('{contact}')
                ->middleware(['permissions:company.read', 'permissions:company.read.contact', 'access-to-contact'])
                ->group(function () {
                    Route::get('/', [ContactController::class, 'show']);
                    Route::get('/deals', [ContactController::class, 'getDeals']);
                    Route::patch('/', [ContactController::class, 'update'])->middleware(['permissions:company.write', 'access-to-contact:write']);
                });
        });

    Route::prefix('agents')
        ->group(static function () {
            Route::get('/', [AgentController::class, 'index']);
            Route::get('/entities', [AgentController::class, 'entities']);
            Route::post('/', [AgentController::class, 'store'])->middleware(['permissions:agent.write']);
            Route::prefix('{agent}')
                ->group(function () {
                    Route::get('/', [AgentController::class, 'get']);
                    Route::get('/deals', [AgentController::class, 'getDeals']);
                    Route::get('/deal-statistics', [AgentController::class, 'getDealStatistics']);
                    Route::patch('/', [AgentController::class, 'update'])->middleware(['permissions:agent.write']);
                    Route::delete('/', [AgentController::class, 'delete'])->middleware(['permissions:agent.write']);
                });
        });

    Route::prefix('broker')->middleware(['permissions:broker.read'])->group(function () {
        Route::post('companies', [CompaniesController::class, 'index']);
        Route::get('company/find/{inn}/{ogrn?}', [CompaniesController::class, 'find']);
        Route::prefix('company')
            ->group(static function () {
                Route::get('{id}', [CompaniesController::class, 'get']);
                Route::get('{id}/balance', [CompaniesController::class, 'balance']);
                Route::get('{id}/balance/document/{year}', [CompaniesController::class, 'balanceDocument']);
                Route::get('{id}/tax', [CompaniesController::class, 'tax']);
                Route::get('{id}/tax-arrears', [CompaniesController::class, 'taxArrears']);
                Route::get('{id}/founders', [CompaniesController::class, 'founders']);
                Route::get('{id}/licenses', [CompaniesController::class, 'licenses']);
                Route::get('{id}/contacts', [CompaniesController::class, 'contacts']);
                Route::get('{id}/contracts', [CompaniesController::class, 'contracts']);
                Route::get('{id}/legal-cases', [CompaniesController::class, 'legalCases']);
                Route::get('{id}/account-suspensions', [CompaniesController::class, 'accountSuspensions']);
                Route::get('{id}/employee', [CompaniesController::class, 'employee']);
                Route::get('{id}/directors', [CompaniesController::class, 'directors']);
                Route::get('{id}/bank-registry', [CompaniesController::class, 'bankRegistry']);
                Route::get('{id}/msp-supports', [CompaniesController::class, 'mspSupports']);
                Route::get('{id}/rnp', [CompaniesController::class, 'rnp']);
                Route::get('{id}/cbr-black-list', [CompaniesController::class, 'cbrBlackList']);
                Route::get('{id}/federal-messages', [CompaniesController::class, 'federalMessages']);
                Route::get('{id}/federal-messages/{messageId}/document/{documentId}/download', [CompaniesController::class, 'federalMessageDocumentDownload']);
                Route::get('{id}/events', [CompaniesController::class, 'events']);
                Route::get('{id}/sanction', [CompaniesController::class, 'sanction']);
                Route::get('{id}/seller', [CompaniesController::class, 'seller']);
                Route::get('{id}/scoring', [CompaniesController::class, 'scoring']);
            });

        Route::post('winners', [WinnersController::class, 'index']);
        Route::get('winners/excel', [WinnersController::class, 'excel']);
        Route::prefix('winner')
            ->group(static function () {
                Route::get('{id}', [WinnersController::class, 'get']);
            });
    });

    Route::get('task-statuses', [TaskStatusController::class, 'statuses'])->name('task.statuses');

    Route::prefix('tasks')->name('tasks.')->group(function () {
        Route::get('/', [TaskController::class, 'list'])->name('list');
        Route::get('grouped', [TaskController::class, 'listGroupByStatuses'])->name('list-by-statuses');
        Route::get('grouped/stats', [TaskController::class, 'statsGroupByStatuses'])->name('stats-by-statuses');
        Route::get('non-viewed', [TaskController::class, 'getNonViewedTasks'])->name('show.non-viewed');
        Route::get('check-count', [TaskController::class, 'getCheckTaskCount'])->name('check-count');
    });
    Route::prefix('task')->name('task.')->group(function () {
        Route::post('/', [TaskController::class, 'create'])->name('create');
        Route::prefix('{task}')->middleware(['access-to-task'])->group(function () {
            Route::get('/', [TaskController::class, 'show'])->name('show');
            Route::delete('/', [TaskController::class, 'delete'])->name('delete')->middleware(['permissions:task.remove']);
            Route::get('recalculate', [TaskController::class, 'recalculateTimes'])->name('recalculate');
            Route::patch('message', [TaskController::class, 'changeMessage'])->name('patch.message');
            Route::patch('responsible', [TaskController::class, 'changeResponsible'])->name('patch.responsible');
            Route::patch('estimate', [TaskController::class, 'changeEstimate'])->middleware(['permissions:task.estimate.write'])->name('patch.estimate');
            Route::patch('has-error', [TaskController::class, 'changeHasError'])->name('patch.has-error');
            Route::patch('is-urgency', [TaskController::class, 'changeIsUrgency'])->name('patch.is-urgency');
            Route::patch('type', [TaskController::class, 'changeType'])->name('patch.type');
            Route::post('ready', [TaskStatusController::class, 'ready'])->name('ready');
            Route::post('start', [TaskStatusController::class, 'start'])->name('start');
            Route::post('pause', [TaskStatusController::class, 'pause'])->name('pause');
            Route::post('lunch', [TaskStatusController::class, 'lunch'])->name('lunch');
            Route::post('finish', [TaskStatusController::class, 'finish'])->name('finish');
            Route::post('return', [TaskStatusController::class, 'return'])->name('return');
            Route::post('not-relevant', [TaskStatusController::class, 'notRelevant'])->name('not-relevant');
            Route::post('check', [TaskStatusController::class, 'check'])->name('check');
            Route::post('verified', [TaskStatusController::class, 'verified'])->name('verified');

            Route::prefix('comments')->name('crm.task.comments.')->group(static function () {
                Route::get('/', [TaskCommentController::class, 'index'])->name('task-comments');
                Route::post('/', [TaskCommentController::class, 'store'])->name('task-comment-create');
                Route::prefix('/{comment}')->group(static function () {
                    Route::put('/', [TaskCommentController::class, 'update'])->name('task-comment-update');
                    Route::post('/upload', [TaskCommentController::class, 'upload'])->name('task-comment-upload');
                    Route::get('/files/{file}', [TaskCommentController::class, 'download'])->name('task-comment-file');
                    Route::delete('/files/{file}', [TaskCommentController::class, 'deleteFile'])->name('task-comment-file-delete');
                });
            });
        });
    });

    Route::prefix('comments')->name('comments.')->group(function () {
        Route::get('files/{file}', [CommentFileController::class, 'download'])->name('comments.files.download');
    });

    Route::prefix('history')->name('history.')->group(function () {
        Route::get('/deal/{deal}', [DealHistoryController::class, 'index'])->name('deal');
        Route::get('/company/{company}', [CompanyHistoryController::class, 'index'])->name('company');
        Route::get('/task/{task}', [TaskHistoryController::class, 'index'])->name('task');
    });
});
