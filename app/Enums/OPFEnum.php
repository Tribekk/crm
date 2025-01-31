<?php

declare(strict_types=1);

namespace App\Enums;

use App\Crm\Enums\Contracts\PlainValuesInterface;
use App\Crm\Traits\EnumPlainValues;

/**
 * Class OPFEnum
 *
 * @package App\Enums
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
enum OPFEnum: string implements PlainValuesInterface
{
    use EnumPlainValues;

    case ALL = 'ALL';
    case IP = 'IP';
    case UL = 'UL';

    public function getTitle(): string
    {
        return match ($this) {
            OPFEnum::ALL => 'Любая',
            OPFEnum::IP => 'ИП',
            OPFEnum::UL => 'ЮЛ',
        };
    }
}
