<?php

namespace App\Enums;

use App\Crm\Enums\Contracts\PlainValuesInterface;
use App\Crm\Traits\EnumPlainValues;

enum PeriodsEnum: string implements PlainValuesInterface
{
    use EnumPlainValues;

    case TODAY = 'TODAY';
    case YESTERDAY = 'YESTERDAY';
    case WEEK = 'WEEK';
    case MONTH = 'MONTH';
    case CUSTOM = 'CUSTOM';
}
