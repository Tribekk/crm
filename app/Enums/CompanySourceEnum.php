<?php

declare(strict_types=1);

namespace App\Enums;

use App\Crm\Enums\Contracts\PlainValuesInterface;
use App\Crm\Traits\EnumPlainValues;

/**
 * Class CompanySourceEnum
 *
 * @package App\Enums
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
enum CompanySourceEnum: string implements PlainValuesInterface
{
    use EnumPlainValues;

    case BROKER = 'BROKER';
    case CRM_COMPANY = 'CRM_COMPANY';

    public function getTitle(): string
    {
        return match ($this) {
            CompanySourceEnum::BROKER => 'Брокер',
            CompanySourceEnum::CRM_COMPANY => 'Компании CRM',
        };
    }
}
