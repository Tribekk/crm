<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Users\UserController;


Route::group(['middleware' => 'auth:sanctum'], static function () {
    // region Работа с пользователями
    Route::prefix('users')
        ->group(static function () {
            Route::get('/', [UserController::class, 'index'])->middleware(['can:users.read']);

            // employee
            Route::post('/create', [UserController::class, 'createAdmin'])->middleware(['can:users.create']);

            Route::prefix('{user}')
                ->middleware(['can:users.read'])
                ->group(function () {
                    Route::get('/', [UserController::class, 'show'])->middleware([]);
                    Route::post('/', [UserController::class, 'update'])->middleware(['can:users.update']);
                    Route::delete('/', [UserController::class, 'delete'])->middleware(['can:users.delete']);
                    Route::post('/blocked', [UserController::class, 'toggleBlock'])->middleware(['can:users.update']);
                    Route::get('/auth/token', [UserController::class, 'getAuthToken'])->middleware(['can:users.auth']);

                    Route::get('/access', [UserController::class, 'getPermissionByUser'])->middleware(['can:users.role-read']);
                    Route::post('/access/save', [UserController::class, 'updatePermissionUser'])->middleware(['can:users.role-update']);
                });
        });
});
// endregion
