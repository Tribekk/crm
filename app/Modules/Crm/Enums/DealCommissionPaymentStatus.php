<?php

namespace App\Modules\Crm\Enums;

use App\Modules\Crm\Enums\Contracts\HasTitleInterface;
use App\Modules\Crm\Enums\Contracts\PlainValuesInterface;
use App\Modules\Crm\Traits\EnumPlainValues;

enum DealCommissionPaymentStatus: string implements HasTitleInterface, PlainValuesInterface
{
    use EnumPlainValues;

    case PAID = 'PAID';
    case NOT = 'NOT';

    public function getTitle(): string
    {
        return match ($this) {
            DealCommissionPaymentStatus::PAID => 'Оплачен',
            DealCommissionPaymentStatus::NOT => 'Не оплачен',
        };
    }
}
