<?php

namespace App\Crm\Enums;

use App\Crm\Enums\Contracts\HasTitleInterface;
use App\Crm\Enums\Contracts\PlainValuesInterface;
use App\Crm\Traits\EnumPlainValues;

enum DealBudgetPaymentStatus: string implements HasTitleInterface, PlainValuesInterface
{
    use EnumPlainValues;

    case PAID = 'PAID';
    case NOT = 'NOT';

    public function getTitle(): string
    {
        return match ($this) {
            DealBudgetPaymentStatus::PAID => 'Оплачен',
            DealBudgetPaymentStatus::NOT => 'Не оплачен',
        };
    }
}
