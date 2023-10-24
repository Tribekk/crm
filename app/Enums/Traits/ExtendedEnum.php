<?php

namespace App\Enums\Traits;

/**
 * @mixin \MyCLabs\Enum\Enum
 */
trait ExtendedEnum
{
    /**
     * Находится ли enum в массиве с enums
     *
     * @param array $enums
     *
     * @return bool
     */
    public function in(array $enums): bool
    {
        /** @var \MyCLabs\Enum\Enum $enum */
        foreach ($enums as $enum) {
            if ($enum->equals($this)) {
                return true;
            }
        }
        return false;
    }
    
    /**
     * @return array
     */
    public static function valuesPlain(): array
    {
        $result = [];
        
        /** @var \MyCLabs\Enum\Enum $value */
        foreach (static::values() as $value) {
            $result[] = $value->getValue();
        }
        
        return $result;
    }
}
