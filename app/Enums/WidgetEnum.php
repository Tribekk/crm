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
    case ANALYST_WORKLOAD = 'analystWorkload';
    case COMPLETED_TODAY = 'completedToday';
    case TASKS_WITH_ERRORS = 'tasksWithErrors';
    case TASKS_PLAN_FACT = 'tasksPlanFact';
    case PRODUCTION = 'production';
    case TASKS_24 = 'tasks24';

    /**
     * Размеры виджетов
     *
     * @return int
     */
    public function getSize(): int
    {
        return match ($this) {
            WidgetEnum::DASHBOARD_STATUSES => 3,
            WidgetEnum::STATISTICS_ACTIVE_STATUSES => 1,
            WidgetEnum::STATISTICS_ACTIVE_SOURCES => 1,
            WidgetEnum::STATISTICS_ACTIVE_CREATED_MANAGERS => 1,
            WidgetEnum::STATISTICS_ACTIVE_PAID_MANAGERS => 1,
            WidgetEnum::ANALYST_WORKLOAD => 1,
            WidgetEnum::COMPLETED_TODAY => 1,
            WidgetEnum::TASKS_WITH_ERRORS => 1,
            WidgetEnum::TASKS_PLAN_FACT => 1,
            WidgetEnum::PRODUCTION => 1,
            WidgetEnum::TASKS_24 => 1,
        };
    }
}
