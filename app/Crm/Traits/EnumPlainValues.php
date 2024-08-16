<?php

namespace App\Crm\Traits;

/**
 * @mixin \BackedEnum
 */
trait EnumPlainValues
{
    public static function plain(): array
    {
        return array_map(function (\BackedEnum $enum) {
            return $enum->value;
        }, static::cases());
    }
}
