<?php

namespace App\Enums\Traits;

/**
 * @mixin \BackedEnum
 */
trait WithExtensions
{
    public function in(...$enums): bool
    {
        if (in_array($this, $enums)) {
            return true;
        }

        if (in_array($this->value, $enums, true)) {
            return true;
        }

        return false;
    }
}
