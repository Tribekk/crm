<?php

use App\Http\Controllers\Api\Statistics\Admin\UserStatisticController;
use App\Http\Controllers\Api\Users\UserAccessController;
use App\Http\Controllers\Api\Users\UserProductionRateController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Users\UserController;


Route::group(['middleware' => ['auth:sanctum', 'auth.check']], static function () {
    // region Работа с пользователями
    Route::prefix('users')
        ->group(static function () {
            Route::get('/', [UserController::class, 'index']);
            Route::get('employees', [UserController::class, 'getEmployeesUsers']);
            Route::get('leaders', [UserController::class, 'getLeadersUsers']);
            Route::get('curators', [UserController::class, 'getCuratorsUsers']);
            Route::get('agents', [UserController::class, 'getAgentsUsers']);
            Route::get('department/{department}', [UserController::class, 'getUsersByDepartment']);
            Route::get('get-group-by-department', [UserController::class, 'getGroupByDepartment']);
            Route::post('create', [UserController::class, 'create'])->middleware(['can:users.create']);
            Route::prefix('{user}')
                ->name('user.')
                /*->middleware(['can:users.read'])*/
                ->group(function () {
                    Route::get('/', [UserController::class, 'show']);
                    Route::post('/', [UserController::class, 'update']);//->middleware(['can:users.update']);
                    Route::delete('/', [UserController::class, 'delete']);//->middleware(['can:users.delete']);
                    Route::post('/blocked', [UserController::class, 'toggleBlock']);//->middleware(['can:users.update']);
                    Route::get('/auth/token', [UserController::class, 'getAuthToken']);//->middleware(['can:users.auth']);

                    Route::get('/access', [UserController::class, 'getPermissionByUser']);//->middleware(['can:users.role-read']);
                    Route::post('/access/save', [UserController::class, 'updatePermissionUser']);//->middleware(['can:users.role-update']);

                    Route::prefix('statistic')
                        ->group(function () {
                            Route::prefix('bids')->group(function () {
                                Route::get('/created', [UserStatisticController::class, 'getBidCreated']);
                                Route::get('/released', [UserStatisticController::class, 'getBidReleased']);
                                Route::get('/released-month', [UserStatisticController::class, 'releasedMonth']);
                                Route::prefix('funnel')->group(function () {
                                    Route::get('/created-count', [UserStatisticController::class, 'funnelCreatedCountBids']);
                                    Route::get('/created-sum', [UserStatisticController::class, 'funnelCreatedSumBids']);
                                });
                            });

                            Route::get('all/month', [UserStatisticController::class, 'monthStatistic']);
                            Route::get('calendar', [UserStatisticController::class, 'calendarStatistic']);
                            Route::get('bid-count', [UserStatisticController::class, 'getStatisticsBidCount']);
                            Route::get('conversion', [UserStatisticController::class, 'getConversion']);

                            Route::get('amount-earned', [UserStatisticController::class, 'getAmountEarned']);

                            Route::get('percentage-released', [UserStatisticController::class, 'getPercentageReleased']);
                            Route::get('income', [UserStatisticController::class, 'income']);
                            Route::get('main', [UserStatisticController::class, 'main']);
                        });

                    Route::get('/production-rates', [UserProductionRateController::class, 'get']);
                    Route::post('/production-rates', [UserProductionRateController::class, 'addYear']);
                    Route::patch('/production-rates', [UserProductionRateController::class, 'update']);

                    Route::post('department', [UserController::class, 'attachToDepartment'])->name('department.update');

                    Route::prefix('api-access')
                        ->group(function () {
                            Route::get('/', [UserAccessController::class, 'get']);
                            Route::post('/', [UserAccessController::class, 'store']);
                            Route::delete('/', [UserAccessController::class, 'delete']);
                        });
                });
        });
});
// endregion
