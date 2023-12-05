<?php

use Illuminate\Support\Facades\Route;

Route::group(
    ['prefix' => 'dev/profiler'],
    function () {
        Route::get('{hash}', [\Modules\Profiler\Http\Controllers\ProfilerController::class, 'show']);
    }
);
