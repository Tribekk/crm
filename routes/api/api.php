<?php

use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\Bids\BidOfferController;
use App\Http\Controllers\Api\Bids\BidStatisticController;
use App\Http\Controllers\Api\Bids\Documents\DocumentController;
use App\Http\Controllers\Api\Bids\Documents\IndividualDocumentController;
use App\Http\Controllers\Api\Bids\Documents\OfferDocumentController;
use App\Http\Controllers\Api\Bids\PurchaseController;
use App\Http\Controllers\Api\Broker\CompaniesController;
use App\Http\Controllers\Api\Broker\WinnersController;
use App\Http\Controllers\Api\Department\DepartmentController;
use App\Http\Controllers\Api\Directory\BankDirectoryController;
use App\Http\Controllers\Api\Entity\EntityController;
use App\Http\Controllers\Api\GosBaseWinnersController;
use App\Http\Controllers\Api\LogActivityUserController;
use App\Http\Controllers\Api\News\NewsController;
use App\Http\Controllers\Api\TaskTypes\TaskTypesController;
use App\Http\Controllers\Api\Users\PermissionController;
use App\Http\Controllers\Api\Users\RoleController;
use App\Modules\Tasks\Http\Controllers\TasksController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth:sanctum', 'auth.check']], static function () {

    Route::prefix('roles')->middleware(['can:role.read'])
        ->group(static function () {
            Route::get('/', [RoleController::class, 'index']);
            Route::post('/', [RoleController::class, 'store'])->middleware(['can:role.write']);
            Route::prefix('{role}')->name('role.')->group(function () {
                Route::get('/', [RoleController::class, 'get'])->name('get');
                Route::put('/', [RoleController::class, 'update'])->name('update')->middleware(['can:role.write']);
                Route::delete('/', [RoleController::class, 'destroy'])->name('destroy')->middleware(['can:role.write']);
            });
        });

    Route::get('entity/load', [EntityController::class, 'getEntityShortInfo']);
    Route::get('purchase/load', [PurchaseController::class, 'getPurchase']);
    Route::get('bik/load', [EntityController::class, 'getBankInformationByBik']);

    Route::prefix('access')->group(function () {
        Route::get('/permissions', [PermissionController::class, 'permissionList']);
    });

    Route::prefix('documents')
        ->group(function () {
            Route::prefix('individual')
                ->group(function () {
                    Route::get('/', [IndividualDocumentController::class, 'enums']);
                    Route::post('/{bid}', [IndividualDocumentController::class, 'create']);
                    Route::put('/{document}', [IndividualDocumentController::class, 'update']);
                    Route::delete('/{document}', [IndividualDocumentController::class, 'remove']);
                });
            Route::get('/{bid}', [DocumentController::class, 'index']);
            Route::post('/{document}/upload', [DocumentController::class, 'upload']);
            Route::get('/{document}/generate', [DocumentController::class, 'generate']);
            Route::get('/{document}/download', [DocumentController::class, 'download']);
            Route::delete('/{document}', [DocumentController::class, 'remove']);
            Route::prefix('offer')
                ->group(function () {
                    Route::post('/{document}/upload', [OfferDocumentController::class, 'upload']);
                    Route::get('/{document}/generate', [OfferDocumentController::class, 'generate']);
                    Route::get('/{document}/download', [OfferDocumentController::class, 'download']);
                    Route::delete('/{document}', [OfferDocumentController::class, 'remove']);
                });
        });

    Route::prefix('offer')->name('offer.')->group(function () {
        Route::get('/{bid}', [BidOfferController::class, 'index'])->name('get-offers');
        Route::put('/{bid}', [BidOfferController::class, 'store'])->name('create-offers');
        Route::prefix('{offer}')
            ->group(function () {
                Route::post('/toggle', [BidOfferController::class, 'toggle'])->name('toggle-bank-offer');
                Route::post('/bank', [BidOfferController::class, 'updateBank'])->name('update-bank-offer');
                Route::post('/tariff-value', [BidOfferController::class, 'updateTariffValue'])->name('update-tariff-value-offer');
                Route::post('/reward-percent', [BidOfferController::class, 'updateRewardPercent'])->name('update-reward-percent-offer');
                Route::delete('/', [BidOfferController::class, 'remove'])->name('remove-offer');
                Route::post('/desired/tariff-value', [BidOfferController::class, 'updateDesiredTariffValue'])->name('update-desired-tariff-value-offer');
                Route::post('/desired/reward-percent', [BidOfferController::class, 'updateDesiredRewardPercent'])->name('update-desired-reward-percent-offer');
                Route::delete('/desired', [BidOfferController::class, 'removeDesired'])->name('remove-desired-offer');
                Route::get('/desired/approve', [BidOfferController::class, 'approveDesired'])->name('remove-desired-approve');
            });
    });

    Route::prefix('statistic')
        ->group(static function () {
            Route::prefix('bids')->group(function () {
                Route::post('last-released', [BidStatisticController::class, 'lastReleasedBids']);
                Route::post('statuses-count', [BidStatisticController::class, 'statusesCount']);
            });
        });

    Route::prefix('logs')->middleware(['can:history'])
        ->group(static function () {
            Route::get('/activity/users', [LogActivityUserController::class, 'index']);
        });

    Route::prefix('directory')
        ->group(function () {
            Route::get('bank', [BankDirectoryController::class, 'index']);
        });

    // region Работа с логами активности
    Route::prefix('winners')
        ->group(static function () {
            Route::get('/', [GosBaseWinnersController::class, 'get']);
        });
    // endregion

    // region работа с новостями
    Route::prefix('news')
        ->group(static function () {
            Route::get('/actual', [NewsController::class, 'allActual']);
            Route::get('/images/{fileName}', [NewsController::class, 'image']);

            Route::get('/', [NewsController::class, 'index']);
            Route::post('/', [NewsController::class, 'store']);
            Route::get('/{news}', [NewsController::class, 'show'])->whereNumber(['news']);
            Route::delete('/{news}', [NewsController::class, 'delete'])->whereNumber(['news']);
        });
    // endregion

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

    Route::prefix('broker')->middleware(['can:broker.read'])->group(function () {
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

    Route::get('departments', [DepartmentController::class, 'index'])->name('departments.index');
    Route::prefix('department')->name('department.')->group(function () {
        Route::post('/', [DepartmentController::class, 'create'])->name('create')->middleware(['can:directory.write']);
        Route::prefix('{department}')->group(function () {
            Route::patch('/', [DepartmentController::class, 'update'])->name('update')->middleware(['can:directory.write']);
            Route::delete('/', [DepartmentController::class, 'delete'])->name('delete')->middleware(['can:directory.write']);
        });
    });

    Route::get('task-types', [TaskTypesController::class, 'index'])->name('task-types.index');
    Route::prefix('task-type')->name('task-type.')->group(function () {
        Route::post('', [TaskTypesController::class, 'create'])->name('create')->middleware(['can:directory.write']);
        Route::prefix('{taskType}')->group(function () {
            Route::patch('', [TaskTypesController::class, 'update'])->name('update')->middleware(['can:directory.write']);
            Route::delete('', [TaskTypesController::class, 'delete'])->name('delete')->middleware(['can:directory.write']);
        });
    });

    Route::get('task-statuses', [TasksController::class, 'statuses'])->name('task.statuses');

    Route::prefix('tasks')->name('tasks.')->group(function () {
        Route::get('', [TasksController::class, 'list'])->name('list');
        Route::prefix('my')->name('my.')->group(function () {
            Route::get('as-responsible', [TasksController::class, 'listAsResponsible'])->name('as-responsible');
            Route::get('as-author', [TasksController::class, 'listAsAuthor'])->name('as-author');
        });
        Route::get('non-viewed', [TasksController::class, 'getNonViewedTasks'])->name('show.non-viewed');
    });
    Route::prefix('task')->name('task.')->group(function () {
        Route::post('', [TasksController::class, 'create'])->name('create');
        Route::prefix('{task}')->group(function () {
            Route::get('', [TasksController::class, 'show'])->name('show');
            Route::get('target', [TasksController::class, 'getTarget'])->name('show.target');
            Route::get('history', [TasksController::class, 'getHistory'])->name('history');
            Route::patch('responsible', [TasksController::class, 'changeResponsible'])->name('patch.responsible');
            Route::patch('estimate', [TasksController::class, 'changeEstimate'])->name('patch.estimate');
            Route::patch('type', [TasksController::class, 'changeType'])->name('patch.type');
            Route::post('comment', [TasksController::class, 'addComment'])->name('add-comment');
            Route::post('start', [TasksController::class, 'start'])->name('start');
            Route::post('pause', [TasksController::class, 'pause'])->name('pause');
            Route::post('return', [TasksController::class, 'return'])->name('return');
            Route::post('finish', [TasksController::class, 'finish'])->name('finish');
        });
    });
});
