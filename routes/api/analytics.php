<?php

use App\Modules\Analytics\Http\Controllers\AnalyticsController;
use App\Modules\Analytics\Http\Controllers\DesktopController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => 'auth:sanctum'], static function () {
    Route::prefix('analytics')->name('analytics.')->group(function () {
        Route::get('/created-bids', [AnalyticsController::class, 'getCreatedBids'])->name('created-bids');
        Route::get('/created-bids/report', [AnalyticsController::class, 'getCreatedBidsReport'])->name('created-bids');
        Route::get('/issued-bg', [AnalyticsController::class, 'getIssuedBg'])->name('issued-bg');
        Route::get('/issued-bg/report', [AnalyticsController::class, 'getIssuedBgReport'])->name('issued-bg');
        Route::get('/advertising-traffic', [AnalyticsController::class, 'getAdvertisingTraffic'])->name('advertising-traffic');
        Route::get('/advertising-traffic/report', [AnalyticsController::class, 'getAdvertisingTrafficReport'])->name('advertising-traffic');
        Route::get('/pl', [AnalyticsController::class, 'getPL'])->name('pl');
        Route::get('/pl/report', [AnalyticsController::class, 'getPLReport'])->name('pl');
    });
    Route::prefix('desktop')->name('desktop.')->group(function () {
        Route::get('/boards-statistics', [DesktopController::class, 'getBoardsStatistics'])->name('boards-statistics');
        Route::get('/active-clients-statistics/statuses', [DesktopController::class, 'getActiveClientsStatusesStatistics'])->name('active-clients-statistics-statuses');
        Route::get('/active-clients-statistics/sources', [DesktopController::class, 'getActiveClientsSourcesStatistics'])->name('active-clients-statistics-statuses');
    });
});
