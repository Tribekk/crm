<?php

namespace App\Enums\Traits;

use MyCLabs\Enum\Enum;

/**
 * @mixin Enum
 */
trait ExtendedEnum
{
    /**
     * @return array
     */
    public static function valuesPlain(): array
    {
        $result = [];

        /** @var Enum $value */
        foreach (static::values() as $value) {
            $result[] = $value->getValue();
        }

        return $result;
    }

    /**
     * Находится ли enum в массиве с enums
     *
     * @param array $enums
     *
     * @return bool
     */
    public function in(array $enums): bool
    {
        /** @var Enum $enum */
        foreach ($enums as $enum) {
            if ($enum->equals($this)) {
                return true;
            }
        }
        return false;
    }
}
