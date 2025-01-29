<?php

namespace App\Crm\Traits;

use BackedEnum;

/**
 * @mixin BackedEnum
 */
trait EnumPlainValues
{
    public static function plain(): array
    {
        return array_map(function (BackedEnum $enum) {
            return $enum->value;
        }, static::cases());
    }
}
