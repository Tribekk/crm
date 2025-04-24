<?php

namespace App\Modules\Personnel\Enums;

use App\Enums\Contracts\HasExtensions;
use App\Enums\Contracts\HasPlainValues;
use App\Enums\Contracts\HasTitle;
use App\Enums\Traits\WithExtensions;
use App\Enums\Traits\WithPlainValues;

enum SalaryType: string implements HasTitle, HasPlainValues, HasExtensions
{
    use WithPlainValues;
    use WithExtensions;

    case PRODUCTION = 'PRODUCTION';
    case FIXED = 'FIXED';

    public function getTitle(): string
    {
        return match ($this) {
            SalaryType::PRODUCTION => 'Выработка',
            SalaryType::FIXED => 'Фиксированный оклад',
        };
    }
}
