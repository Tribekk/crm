<?php

declare(strict_types=1);

namespace App\Enums\Criteria;

use App\Modules\Crm\Traits\EnumPlainValues;

/**
 * Class CompanySourceEnum
 *
 * @package App\Enums
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
enum UserCriteriaTypeEnum: string
{
    use EnumPlainValues;

    case ALL = 'all';
    case MY = 'my';
    case LIST = 'list';
}
