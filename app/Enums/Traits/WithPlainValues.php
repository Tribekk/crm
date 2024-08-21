<?php

namespace App\Enums\Traits;

/**
 * @mixin \BackedEnum
 */
trait WithPlainValues
{
    public static function plain(): array
    {
        return array_map(function (\BackedEnum $enum) {
            return $enum->value;
        }, static::cases());
    }
}
