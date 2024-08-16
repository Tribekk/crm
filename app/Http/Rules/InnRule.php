<?php

namespace App\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class InnRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $length = strlen($value);

        if (!($length === 10 || $length === 12)) {
            $fail(__('Недопустимая кол-во символов'));
        }
    }
}
