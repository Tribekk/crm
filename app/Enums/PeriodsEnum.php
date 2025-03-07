<?php

namespace App\Enums;

use App\Modules\Crm\Enums\Contracts\PlainValuesInterface;
use App\Modules\Crm\Traits\EnumPlainValues;

enum PeriodsEnum: string implements PlainValuesInterface
{
    use EnumPlainValues;

    case TODAY = 'TODAY';
    case YESTERDAY = 'YESTERDAY';
    case WEEK = 'WEEK';
    case MONTH = 'MONTH';
    case CUSTOM = 'CUSTOM';
}
