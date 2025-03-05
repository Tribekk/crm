<?php

namespace App\Modules\Personnel\Enums;

use App\Enums\Contracts\HasExtensions;
use App\Enums\Contracts\HasPlainValues;
use App\Enums\Contracts\HasTitle;
use App\Enums\Traits\WithExtensions;
use App\Enums\Traits\WithPlainValues;

enum ProductionCalendarType: string implements HasTitle, HasPlainValues, HasExtensions
{
    use WithPlainValues;
    use WithExtensions;

    case FREE = 'FREE';
    case SHORT = 'SHORT';
    case WORKING = 'WORKING';

    public function getTitle(): string
    {
        return match ($this) {
            ProductionCalendarType::FREE => 'Выходной день',
            ProductionCalendarType::SHORT => 'Предпраздничный день, продолжительность работы сокращена на 1 час',
            ProductionCalendarType::WORKING => 'Рабочий день',
        };
    }
}
