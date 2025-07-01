<?php

declare(strict_types=1);

namespace App\Enums;

use App\Modules\Crm\Enums\Contracts\PlainValuesInterface;
use App\Modules\Crm\Traits\EnumPlainValues;

/**
 * Class OPFEnum
 *
 * @package App\Enums
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
enum CrmEventEnum: string implements PlainValuesInterface
{
    use EnumPlainValues;

    case DEAL_COMMENT = 'deal-comment';
    case LOG_RECORD = 'log-record';
    case TASK = 'task';
    case TASK_LOG_RECORD = 'task-log-record';
    case TASK_COMMENT = 'task-comment';

    public function getTitle(): string
    {
        return match ($this) {
            CrmEventEnum::DEAL_COMMENT => 'Комментарий к сделке',
            CrmEventEnum::LOG_RECORD => 'Событие',
            CrmEventEnum::TASK => 'Задача',
            CrmEventEnum::TASK_LOG_RECORD => 'Событие в задаче',
            CrmEventEnum::TASK_COMMENT => 'Комментарий к задаче',
        };
    }
}
