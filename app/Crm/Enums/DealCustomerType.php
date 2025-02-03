<?php

namespace App\Crm\Enums;

use App\Crm\Enums\Contracts\HasTitleInterface;
use App\Crm\Enums\Contracts\PlainValuesInterface;
use App\Crm\Traits\EnumPlainValues;

enum DealCustomerType: string implements HasTitleInterface, PlainValuesInterface
{
    use EnumPlainValues;

    case CLIENT = 'CLIENT';
    case AGENT = 'AGENT';
    case ENTITY = 'ENTITY';

    public function getTitle(): string
    {
        return match ($this) {
            DealCustomerType::CLIENT => 'Клиент',
            DealCustomerType::AGENT => 'Агент',
            DealCustomerType::ENTITY => 'Другое',
        };
    }
}
