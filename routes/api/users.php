<?php

use App\Http\Controllers\Api\User\UserAccessController;
use App\Http\Controllers\Api\User\UserController;
use App\Http\Controllers\Api\User\UserProductionRateController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth:sanctum', 'auth.check']], static function () {
    // region Работа с пользователями
    Route::prefix('users')
        ->group(static function () {
            Route::get('/', [UserController::class, 'index']);
            Route::get('employees', [UserController::class, 'getEmployeesUsers']);
            Route::get('managers', [UserController::class, 'getManagersUsers']);
            Route::get('leaders', [UserController::class, 'getLeadersUsers']);
            Route::get('analytics', [UserController::class, 'getAnalyticsUsers']);
            Route::get('curators', [UserController::class, 'getCuratorsUsers']);
            Route::get('agents', [UserController::class, 'getAgentsUsers']);
            Route::get('department/{department}', [UserController::class, 'getUsersByDepartment']);
            Route::get('get-group-by-department', [UserController::class, 'getGroupByDepartment']);
            Route::post('create', [UserController::class, 'create'])->middleware(['can:user.write']);
            Route::prefix('{user}')
                ->name('user.')
                ->middleware(['can:user.read'])
                ->group(function () {
                    Route::get('/', [UserController::class, 'show']);
                    Route::post('/', [UserController::class, 'update'])->middleware(['can:user.write']);
                    Route::post('/entity', [UserController::class, 'updateEntity'])->middleware(['can:user.write']);
                    Route::delete('/', [UserController::class, 'delete'])->middleware(['can:user.write']);
                    Route::post('/blocked', [UserController::class, 'toggleBlock'])->middleware(['can:user.write']);
                    Route::get('/auth/token', [UserController::class, 'getAuthToken'])->middleware(['can:user.auth']);

                    Route::get('/access', [UserController::class, 'getPermissionByUser']);
                    Route::post('/access/save', [UserController::class, 'updatePermissionUser'])->middleware(['can:user.write']);

                    Route::get('/production-rates', [UserProductionRateController::class, 'get']);
                    Route::post('/production-rates', [UserProductionRateController::class, 'addYear']);
                    Route::patch('/production-rates', [UserProductionRateController::class, 'update']);

                    Route::post('department', [UserController::class, 'attachToDepartment'])->name('department.update');
                    Route::post('widget/toggle', [UserController::class, 'toggleWidget'])->name('widget.toggle');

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
