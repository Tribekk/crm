<?php

declare(strict_types=1);

namespace Modules\DocumentGenerator\Enum;

use App\Modules\Crm\Enums\Contracts\PlainValuesInterface;
use App\Modules\Crm\Traits\EnumPlainValues;

/**
 * Class FieldEnum
 *
 * @package Modules\DocumentGenerator\Enum
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
enum FieldEnum: string implements PlainValuesInterface
{
    use EnumPlainValues;

    case CURRENT_DATE = 'current_date';
    case CURRENT_DATE_FULL_TEXT = 'current_date_full_text';
    case CURRENT_MONTH_FULL_TEXT = 'current_month_full_text';

    case NUMBER = 'number';
}
