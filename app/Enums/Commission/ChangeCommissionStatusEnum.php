<?php

declare(strict_types=1);

namespace App\Enums\Commission;

use MyCLabs\Enum\Enum;

/**
 * @method static ChangeCommissionStatusEnum SUCCESS() Успешно
 * @method static ChangeCommissionStatusEnum FAILED() Неуспешно
 * @method static ChangeCommissionStatusEnum PENDING() Ожидает ответа(ответ по изменению возвращается несинхронно)
 */
class ChangeCommissionStatusEnum extends Enum
{
    public const SUCCESS = 'SUCCESS';
    public const FAILED = 'FAILED';
    public const PENDING = 'PENDING';
}
