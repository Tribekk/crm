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
enum NotificationEnum: string implements PlainValuesInterface
{
    use EnumPlainValues;

    case NEW_TASK = 'NewTaskNotification';
    case TASK_RESPONSIBLE_CHANGED = 'TaskResponsibleChangedNotification';

    public function getTitle(): string
    {
        return match ($this) {
            NotificationEnum::NEW_TASK => 'Создание задачи',
            NotificationEnum::TASK_RESPONSIBLE_CHANGED => 'Назначение исполнителем на задачу',
        };
    }
}
