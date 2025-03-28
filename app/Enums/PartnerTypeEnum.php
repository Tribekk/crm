<?php

namespace App\Enums;

use App\Modules\Crm\Enums\Contracts\PlainValuesInterface;
use App\Modules\Crm\Traits\EnumPlainValues;

enum PartnerTypeEnum: string implements PlainValuesInterface
{
    use EnumPlainValues;
    case FL = 'FL';
    case ORG = 'ORG';
}
