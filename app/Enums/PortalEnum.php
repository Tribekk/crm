<?php

declare(strict_types=1);

namespace App\Enums;

use App\Crm\Enums\Contracts\PlainValuesInterface;
use App\Crm\Traits\EnumPlainValues;

/**
 * Class PortalEnum
 *
 * @package App\Enum
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
enum PortalEnum: string implements PlainValuesInterface
{
    use EnumPlainValues;

    case YOFIN = 'yofin';

    /**
     * @return string
     */
    public function title(): string
    {
        return match ($this) {
            self::YOFIN => 'YoFin',
        };
    }
}
