<?php

use App\Modules\Tasks\Enums\EventType;
use App\Modules\Tasks\Enums\TaskStatus;

return [
    EventType::STATUS_CHANGE->value => [
        TaskStatus::NEW->value => 'Задача создана',
        TaskStatus::EXECUTING->value => 'Задача взята в работу',
        TaskStatus::PAUSED->value => 'Задача поставлена на паузу',
        TaskStatus::FINISHED->value => 'Задача завершена',
        TaskStatus::RETURNED->value => 'Задача возвращена',
    ],
];
