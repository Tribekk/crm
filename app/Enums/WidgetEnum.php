<?php

declare(strict_types=1);

namespace App\Enums;

use App\Modules\Crm\Enums\Contracts\PlainValuesInterface;
use App\Modules\Crm\Traits\EnumPlainValues;

/**
 * Class WidgetEnum
 *
 * @package App\Enums
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
enum WidgetEnum: string implements PlainValuesInterface
{
    use EnumPlainValues;
    case DASHBOARD_STATUSES = 'dashboardStatuses';
    case STATISTICS_ACTIVE_STATUSES = 'statisticsActiveStatuses';
    case STATISTICS_ACTIVE_SOURCES = 'statisticsActiveSources';
    case STATISTICS_ACTIVE_CREATED_MANAGERS = 'statisticsActiveCreatedManagers';
    case STATISTICS_ACTIVE_PAID_MANAGERS = 'statisticsActivePaidManagers';
    case STATISTICS_TASK_ANALYTICS = 'statisticsTaskAnalytics';
    case STATISTICS_TASK_TYPES = 'statisticsTaskTypes';
    case ANALYST_WORKLOAD = 'analystWorkload';
    case COMPLETED_TODAY = 'completedToday';
    case TASKS_WITH_ERRORS = 'tasksWithErrors';
    case TASKS_PLAN_FACT = 'tasksPlanFact';

    /**
     * Размеры виджетов
     *
     * @return int
     */
    public function getSize(): int
    {
        return match ($this) {
            WidgetEnum::DASHBOARD_STATUSES => 100,
            WidgetEnum::STATISTICS_ACTIVE_STATUSES => 50,
            WidgetEnum::STATISTICS_ACTIVE_SOURCES => 50,
            WidgetEnum::STATISTICS_ACTIVE_CREATED_MANAGERS => 50,
            WidgetEnum::STATISTICS_ACTIVE_PAID_MANAGERS => 50,
            WidgetEnum::STATISTICS_TASK_ANALYTICS => 50,
            WidgetEnum::STATISTICS_TASK_TYPES => 50,
            WidgetEnum::ANALYST_WORKLOAD => 50,
            WidgetEnum::COMPLETED_TODAY => 50,
            WidgetEnum::TASKS_WITH_ERRORS => 50,
            WidgetEnum::TASKS_PLAN_FACT => 50,
        };
    }
}
