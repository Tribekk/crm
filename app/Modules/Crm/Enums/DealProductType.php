<?php

namespace App\Modules\Crm\Enums;

use App\Modules\Crm\Enums\Contracts\HasTitleInterface;
use App\Modules\Crm\Enums\Contracts\PlainValuesInterface;
use App\Modules\Crm\Traits\EnumPlainValues;

enum DealProductType: string implements HasTitleInterface, PlainValuesInterface
{
    use EnumPlainValues;

    case FZ_44 = 'FZ_44';
    case FZ_615 = 'FZ_615';
    case FZ_223 = 'FZ_223';
    case KBG = 'KBG';
    case CREDIT = 'CREDIT';
    case TZ = 'TZ';
    case INSURANCE = 'INSURANCE';

    public function getTitle(): string
    {
        return match ($this) {
            DealProductType::FZ_44 => '44-ФЗ',
            DealProductType::FZ_615 => '615-ФЗ',
            DealProductType::FZ_223 => '223-ФЗ',
            DealProductType::KBG => 'КБГ',
            DealProductType::CREDIT => 'Кредит',
            DealProductType::TZ => 'ТЗ',
            DealProductType::INSURANCE => 'Страховка',
        };
    }
}
