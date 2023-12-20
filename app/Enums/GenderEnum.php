<?php

namespace App\Enums;

enum GenderEnum: string
{
    case MALE = 'MALE';
    case FEMALE = 'FEMALE';
    case UNKNOWN = 'UNKNOWN';

    public function title(): string
    {
        return match ($this) {
            GenderEnum::MALE => 'Мужской',
            GenderEnum::FEMALE => 'Женский',
            GenderEnum::UNKNOWN => 'Не определено'
        };
    }
}
