<?php

namespace App\Crm\Enums;

use App\Crm\Enums\Contracts\HasTitleInterface;
use App\Crm\Enums\Contracts\PlainValuesInterface;
use App\Crm\Traits\EnumPlainValues;

enum DealClientType: string implements HasTitleInterface, PlainValuesInterface
{
    use EnumPlainValues;

    case NEW_CLIENT = 'NEW_CLIENT';
    case RETURNED_CLIENT = 'RETURNED_CLIENT';
    case PAYMENT_PERFORMED = 'PAYMENT_PERFORMED';

    public function getTitle(): string
    {
        return match ($this) {
            DealClientType::NEW_CLIENT => 'Новый',
            DealClientType::RETURNED_CLIENT => 'Вернувшийся',
            DealClientType::PAYMENT_PERFORMED => 'Была оплата',
        };
    }
}
