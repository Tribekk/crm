<?php

declare(strict_types=1);

namespace App\Enums;

use App\Modules\Crm\Enums\Contracts\PlainValuesInterface;
use App\Modules\Crm\Traits\EnumPlainValues;

/**
 * Class FounderTypeEnum
 *
 * @package App\Enums
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
enum FounderTypeEnum: string implements PlainValuesInterface
{
    use EnumPlainValues;

    case PERSON = 'PERSON';
    case COMPANY = 'COMPANY';
    case FOREIGNER = 'FOREIGNER';
    case STATE = 'STATE';
}
