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

    case NEW = 'NEW';
    case EXECUTING = 'EXECUTING';
    case PAUSED = 'PAUSED';
    case RETURNED = 'RETURNED';
    case FINISHED = 'FINISHED';

    public function getTitle(): string
    {
        return match ($this) {
            TaskStatus::NEW => 'Новая',
            TaskStatus::EXECUTING => 'В работе',
            TaskStatus::PAUSED => 'Пауза',
            TaskStatus::RETURNED => 'Возврат',
            TaskStatus::FINISHED => 'Выполнена',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            TaskStatus::NEW => 'yellow',
            TaskStatus::EXECUTING => 'blue',
            TaskStatus::PAUSED => 'gray',
            TaskStatus::RETURNED => 'orange',
            TaskStatus::FINISHED => 'green',
        };
    }
}
