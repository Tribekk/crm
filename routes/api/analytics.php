<?php

use App\Modules\Analytics\Http\Controllers\AnalyticsController;
use App\Modules\Analytics\Http\Controllers\WidgetController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth:sanctum', 'auth.check']], static function () {
    Route::prefix('analytics')->middleware(['permissions:analytic.read'])->name('analytics.')->group(function () {
        Route::get('/monitoring-task-execution-time', [AnalyticsController::class, 'getMonitoringTaskExecutionTime'])->name('monitoring-task-execution-time');
        Route::get('/monitoring-task-execution-time/report', [AnalyticsController::class, 'getMonitoringTaskExecutionTimeReport'])->name('monitoring-task-execution-time.report');
        Route::get('/monitoring-closed-task', [AnalyticsController::class, 'getMonitoringClosedTask'])->name('monitoring-closed-task');
        Route::get('/monitoring-closed-task/report', [AnalyticsController::class, 'getMonitoringClosedTaskReport'])->name('monitoring-closed-task.report');
        Route::get('/plan-fact', [AnalyticsController::class, 'getPlanFact'])->name('plan-fact');
        Route::get('/plan-fact/report', [AnalyticsController::class, 'getPlanFactReport'])->name('plan-fact.report');
        Route::get('/production-standard-hours', [AnalyticsController::class, 'getProductionStandardHours'])->name('production-standard-hours');
        Route::get('/production-standard-hours/report', [AnalyticsController::class, 'getProductionStandardHoursReport'])->name('production-standard-hours.report');
        Route::get('/error-report', [AnalyticsController::class, 'getErrorReport'])->name('error-report');
        Route::get('/error-report/report', [AnalyticsController::class, 'getErrorReportReport'])->name('error-report.report');
        Route::get('/task-efficiency', [AnalyticsController::class, 'getTaskEfficiency'])->name('task-efficiency');
        Route::get('/task-efficiency/report', [AnalyticsController::class, 'getTaskEfficiencyReport'])->name('task-efficiency.report');
        Route::get('/companies-analytics', [AnalyticsController::class, 'getCompaniesAnalytics'])->name('companies-analytics');
        Route::get('/companies-analytics/report', [AnalyticsController::class, 'getCompaniesAnalyticsReport'])->name('companies-analytics.report');
        Route::get('/task-summary', [AnalyticsController::class, 'getTaskSummary'])->name('task-summary');
        Route::get('/task-summary/report', [AnalyticsController::class, 'getTaskSummaryReport'])->name('task-summary.report');
        Route::get('/bo-summary', [AnalyticsController::class, 'getBoSummary'])->name('bo-summary');
        Route::get('/bo-summary/report', [AnalyticsController::class, 'getBoSummaryReport'])->name('bo-summary.report');
    });
    Route::prefix('analytics')->middleware(['permissions:analytic.sales.read'])->name('analytics.')->group(function () {
        Route::get('/created-bids', [AnalyticsController::class, 'getCreatedBids'])->name('created-bids');
        Route::get('/created-bids/report', [AnalyticsController::class, 'getCreatedBidsReport'])->name('created-bids.report');
        Route::get('/issued-bg', [AnalyticsController::class, 'getIssuedBg'])->name('issued-bg');
        Route::get('/issued-bg/report', [AnalyticsController::class, 'getIssuedBgReport'])->name('issued-bg.report');
        Route::get('/advertising-traffic', [AnalyticsController::class, 'getAdvertisingTraffic'])->name('advertising-traffic');
        Route::get('/advertising-traffic/report', [AnalyticsController::class, 'getAdvertisingTrafficReport'])->name('advertising-traffic.report');
        Route::get('/conversion-of-source', [AnalyticsController::class, 'getConversionOfSource'])->name('conversion-of-source');
        Route::get('/conversion-of-source/report', [AnalyticsController::class, 'getConversionOfSourceReport'])->name('conversion-of-source.report');
    });
    Route::prefix('analytics')->middleware(['permissions:analytic.financial.read'])->name('analytics.')->group(function () {
        Route::get('/pl', [AnalyticsController::class, 'getPL'])->name('pl');
        Route::get('/pl/report', [AnalyticsController::class, 'getPLReport'])->name('pl.report');
        Route::get('/revenue', [AnalyticsController::class, 'getRevenue'])->name('revenue');
        Route::get('/revenue/report', [AnalyticsController::class, 'getRevenueReportReport'])->name('revenue.report');
        Route::get('/consolidated-banks', [AnalyticsController::class, 'getConsolidatedBanks'])->name('consolidated-banks');
        Route::get('/consolidated-banks/report', [AnalyticsController::class, 'getConsolidatedBanksReport'])->name('consolidated-banks.report');
        Route::get('/agents-income', [AnalyticsController::class, 'getAgentsIncome'])->name('agents-income');
        Route::get('/agents-income/report', [AnalyticsController::class, 'getAgentsIncomeReport'])->name('agents-income.report');
        Route::get('/internship-effectiveness', [AnalyticsController::class, 'getInternshipEffectiveness'])->name('internship-effectiveness');
        Route::get('/internship-effectiveness/report', [AnalyticsController::class, 'getInternshipEffectivenessReport'])->name('internship-effectiveness.report');
        Route::get('/salary', [AnalyticsController::class, 'getSalary'])->name('salary')->middleware(['permissions:analytic.financial.read.salary']);
        Route::get('/salary/report', [AnalyticsController::class, 'getSalaryReport'])->name('salary.report')->middleware(['permissions:analytic.financial.read.salary']);
        Route::get('/department-income', [AnalyticsController::class, 'getDepartmentIncome'])->name('department-income');
        Route::get('/department-income/report', [AnalyticsController::class, 'getDepartmentIncomeReport'])->name('department-income.report');
    });
    Route::prefix('widget')->name('desktop.')->group(function () {
        Route::get('/boards-statistics', [WidgetController::class, 'getBoardsStatistics'])->name('boards-statistics');
        Route::get('/active-clients-statistics/statuses', [WidgetController::class, 'getActiveClientsStatusesStatistics'])->name('active-clients-statistics-statuses');
        Route::get('/active-clients-statistics/sources', [WidgetController::class, 'getActiveClientsSourcesStatistics'])->name('active-clients-statistics-sources');
        Route::get('/active-clients-statistics/created/managers', [WidgetController::class, 'getActiveClientsCreatedManagersStatistics'])->name('active-clients-created-statistics-managers');
        Route::get('/active-clients-statistics/paid/managers', [WidgetController::class, 'getActiveClientsPaidManagersStatistics'])->name('active-clients-paid-statistics-managers');
        Route::get('/executing-tasks/analytics', [WidgetController::class, 'getExecutingTaskAnalyticsStatistics'])->name('executing-task-analytics-statistics');
        Route::get('/executing-tasks/types', [WidgetController::class, 'getExecutingTaskTypesStatistics'])->name('executing-task-types-statistics');
        Route::get('/analyst-workload', [WidgetController::class, 'getAnalystWorkload'])->name('analyst-workload');
        Route::get('/completed-today', [WidgetController::class, 'getCompletedToday'])->name('completed-today');
        Route::get('/tasks-with-errors', [WidgetController::class, 'getTasksWithErrors'])->name('tasks-with-errors');
        Route::get('/tasks-plan-fact', [WidgetController::class, 'getTasksPlanFact'])->name('tasks-plan-fact');
        Route::get('/production', [WidgetController::class, 'getProduction'])->name('production');
        Route::get('/tasks-24', [WidgetController::class, 'getTasks24'])->name('tasks-24');
    });
});
