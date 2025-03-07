<?php

namespace App\Modules\Crm\Traits;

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

    public static function list(): array
    {
        return array_map(function (BackedEnum $enum) {
            return [
                'value' => $enum->value,
                'title' => $enum->getTitle(),
            ];
        }, static::cases());
    }
}
