<?php

use Illuminate\Support\Facades\Route;
use Modules\Profiler\Http\Controllers\ProfilerController;

Route::group(
    ['prefix' => 'dev/profiler'],
    function () {
        Route::get('{hash}', [ProfilerController::class, 'show']);
    }
);
