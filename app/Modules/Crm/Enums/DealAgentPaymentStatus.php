<?php

namespace App\Modules\Crm\Enums;

use App\Modules\Crm\Enums\Contracts\HasTitleInterface;
use App\Modules\Crm\Enums\Contracts\PlainValuesInterface;
use App\Modules\Crm\Traits\EnumPlainValues;

enum DealAgentPaymentStatus: string implements HasTitleInterface, PlainValuesInterface
{
    use EnumPlainValues;

    case PAID = 'PAID';
    case PART = 'PART';
    case NOT = 'NOT';

    public function getTitle(): string
    {
        return match ($this) {
            DealAgentPaymentStatus::PAID => 'Оплачен',
            DealAgentPaymentStatus::PART => 'Частично оплачен',
            DealAgentPaymentStatus::NOT => 'Не оплачен',
        };
    }
}
