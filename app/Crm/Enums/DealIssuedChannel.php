<?php

namespace App\Crm\Enums;

use App\Crm\Enums\Contracts\HasTitleInterface;
use App\Crm\Enums\Contracts\PlainValuesInterface;
use App\Crm\Traits\EnumPlainValues;

enum DealIssuedChannel: string implements HasTitleInterface, PlainValuesInterface
{
    use EnumPlainValues;

    case AGENT = 'AGENT';
    case BANK = 'BANK';
    case PORTAL = 'PORTAL';

    public function getTitle(): string
    {
        return match ($this) {
            DealIssuedChannel::AGENT => 'Платеж на агента',
            DealIssuedChannel::BANK => 'Банк',
            DealIssuedChannel::PORTAL => 'Портал',
        };
    }
}
