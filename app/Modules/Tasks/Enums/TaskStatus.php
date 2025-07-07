<?php

namespace App\Modules\Tasks\Enums;

use App\Enums\Contracts\HasExtensions;
use App\Enums\Contracts\HasPlainValues;
use App\Enums\Contracts\HasTitle;
use App\Enums\Traits\WithExtensions;
use App\Enums\Traits\WithPlainValues;

enum TaskStatus: string implements HasTitle, HasPlainValues, HasExtensions
{
    use WithPlainValues;
    use WithExtensions;

    /** Новая */
    case NEW = 'NEW';

    /** Готова к работе */
    case READY = 'READY';

    /** В работе */
    case EXECUTING = 'EXECUTING';

    /** На паузе */
    case PAUSED = 'PAUSED';

    /** Обед */
    case LUNCH = 'LUNCH';

    /** Возвращена */
    case RETURNED = 'RETURNED';

    /** На проверке */
    case CHECK = 'CHECK';

    /** Проверена */
    case VERIFIED = 'VERIFIED';

    /** Не актуально */
    case NOT_RELEVANT = 'NOT_RELEVANT';

    /** Завершена */
    case FINISHED = 'FINISHED';

    public function getTitle(): string
    {
        return match ($this) {
            TaskStatus::NEW => 'Новая',
            TaskStatus::READY => 'Готова к работе',
            TaskStatus::EXECUTING => 'В работе',
            TaskStatus::PAUSED => 'Пауза',
            TaskStatus::LUNCH => 'Обед',
            TaskStatus::RETURNED => 'Возврат',
            TaskStatus::CHECK => 'На проверке',
            TaskStatus::VERIFIED => 'Проверена',
            TaskStatus::FINISHED => 'Выполнена',
            TaskStatus::NOT_RELEVANT => 'Не актуально',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            TaskStatus::NEW, TaskStatus::PAUSED, TaskStatus::LUNCH, TaskStatus::NOT_RELEVANT => '#E0E1E3',
            TaskStatus::READY, TaskStatus::VERIFIED => '#FEF4DB',
            TaskStatus::EXECUTING => '#C5CAE9',
            TaskStatus::RETURNED, TaskStatus::CHECK => '#806491',
            TaskStatus::FINISHED => '#CFE2A4',
        };
    }

    public function getPriority(): int
    {
        return match ($this) {
            TaskStatus::EXECUTING => 0,
            TaskStatus::LUNCH => 1,
            TaskStatus::VERIFIED => 2,
            TaskStatus::PAUSED => 3,
            TaskStatus::READY => 4,
            TaskStatus::CHECK => 5,
            TaskStatus::NEW => 6,
            TaskStatus::RETURNED => 7,
            TaskStatus::FINISHED => 8,
            TaskStatus::NOT_RELEVANT => 9,
        };
    }
}
