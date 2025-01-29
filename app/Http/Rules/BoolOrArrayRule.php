<?php

namespace App\Http\Rules;

use Illuminate\Contracts\Validation\Rule;

class BoolOrArrayRule implements Rule
{
    /**
     * Determine if the validation rule passes.
     *
     * @param string $attribute
     * @param mixed  $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        return is_bool($value) || is_array($value);
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message(): string
    {
        return 'Значение может быть только массивом или логическим значением';
    }
}
