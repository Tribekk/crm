<?php

namespace App\Modules\Crm\Enums;

use App\Modules\Crm\Enums\Contracts\PlainValuesInterface;
use App\Modules\Crm\Traits\EnumPlainValues;

enum BoardType: string implements PlainValuesInterface
{
    use EnumPlainValues;
    case ACTIVE_CLIENTS = 'ACTIVE_CLIENTS';
    case INACTIVE_CLIENTS = 'INACTIVE_CLIENTS';

    public function getTitle(): string
    {
        return match ($this) {
            BoardType::ACTIVE_CLIENTS => 'Клиенты в активной работе',
            BoardType::INACTIVE_CLIENTS => 'Клиенты без активной работы',
        };
    }
}
