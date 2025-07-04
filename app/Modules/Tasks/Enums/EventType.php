<?php

namespace App\Modules\Tasks\Enums;

use App\Enums\Contracts\HasExtensions;
use App\Enums\Contracts\HasPlainValues;
use App\Enums\Contracts\HasTitle;
use App\Enums\Traits\WithExtensions;
use App\Enums\Traits\WithPlainValues;

enum EventType: string implements HasTitle, HasPlainValues, HasExtensions
{
    use WithPlainValues;
    use WithExtensions;
    case CREATED = 'CREATED';

    case IMPORT = 'IMPORT';
    case STATUS_CHANGE = 'STATUS_CHANGE';
    case RESPONSIBLE_CHANGE = 'RESPONSIBLE_CHANGE';
    case ESTIMATE_CHANGE = 'ESTIMATE_CHANGE';
    case COMMENT_CREATED = 'COMMENT_CREATED';

    public function getTitle(): string
    {
        return match ($this) {
            EventType::CREATED => 'Задача создана',
            EventType::IMPORT => 'Импорт задачи',
            EventType::STATUS_CHANGE => 'Изменение статуса',
            EventType::RESPONSIBLE_CHANGE => 'Изменение исполнителя',
            EventType::ESTIMATE_CHANGE => 'Изменение оценки сроков',
            EventType::COMMENT_CREATED => 'Добавлено примечание',
        };
    }

    public function getChangedField(): string|null
    {
        return match ($this) {
            EventType::CREATED, EventType::IMPORT, EventType::COMMENT_CREATED => null,
            EventType::STATUS_CHANGE => 'status',
            EventType::RESPONSIBLE_CHANGE => 'responsible_id',
            EventType::ESTIMATE_CHANGE => 'estimate_in_minutes',
        };
    }

    public function getPriority(): int
    {
        return array_search($this->value, self::plain());
    }
}
