<?php

namespace App\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class OgrnRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $length = strlen($value);

        if (!($length === 13 || $length === 15)) {
            $fail(__('Недопустимая кол-во символов'));
        }
    }
}
