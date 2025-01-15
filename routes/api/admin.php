<?php

use App\Http\Controllers\Api\DirectoriesController;
use Illuminate\Support\Facades\Route;

Route::get('directories', [DirectoriesController::class, 'index']);


