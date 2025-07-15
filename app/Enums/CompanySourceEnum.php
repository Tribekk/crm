<?php

declare(strict_types=1);

namespace App\Enums;

use App\Modules\Crm\Enums\Contracts\PlainValuesInterface;
use App\Modules\Crm\Traits\EnumPlainValues;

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
    case EGRUL = 'EGRUL';

    public function getTitle(): string
    {
        return match ($this) {
            CompanySourceEnum::BROKER => 'Брокер',
            CompanySourceEnum::CRM_COMPANY => 'Компании CRM',
            CompanySourceEnum::EGRUL => 'ЕГРЮЛ',
        };
    }
}
