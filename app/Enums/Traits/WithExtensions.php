<?php

namespace App\Enums\Traits;

use BackedEnum;

/**
 * @mixin BackedEnum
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
