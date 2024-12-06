<?php

namespace App\Crm\Enums;

use App\Crm\Enums\Contracts\HasTitleInterface;
use App\Crm\Enums\Contracts\PlainValuesInterface;
use App\Crm\Traits\EnumPlainValues;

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
