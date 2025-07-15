<?php

namespace App\Enums;

use App\Modules\Crm\Enums\Contracts\PlainValuesInterface;
use App\Modules\Crm\Traits\EnumPlainValues;

enum AgentCategoryEnum: string implements PlainValuesInterface
{
    use EnumPlainValues;
    case AGENT = 'AGENT';
    case BANKER = 'BANKER';
}
