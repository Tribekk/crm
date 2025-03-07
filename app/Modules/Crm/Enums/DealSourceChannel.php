<?php

namespace App\Modules\Crm\Enums;

use App\Modules\Crm\Enums\Contracts\HasTitleInterface;
use App\Modules\Crm\Enums\Contracts\PlainValuesInterface;
use App\Modules\Crm\Traits\EnumPlainValues;

enum DealSourceChannel: string implements HasTitleInterface, PlainValuesInterface
{
    use EnumPlainValues;

    case MANAGER = 'MANAGER';
    case ROBOT = 'ROBOT';

    public function getTitle(): string
    {
        return match ($this) {
            DealSourceChannel::MANAGER => 'Создано менеджером',
            DealSourceChannel::ROBOT => 'Создано роботом',
        };
    }
}
