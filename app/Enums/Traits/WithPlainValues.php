<?php

namespace App\Enums\Traits;

use BackedEnum;

/**
 * @mixin BackedEnum
 */
trait WithPlainValues
{
    public static function plain(): array
    {
        return array_map(function (BackedEnum $enum) {
            return $enum->value;
        }, static::cases());
    }
}
