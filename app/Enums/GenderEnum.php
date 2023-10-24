<?php

namespace App\Enums;


enum GenderEnum: string
{
    case MALE = 'MALE';

    case FEMALE = 'FEMALE';
    case UNKNOWN = 'UNKNOWN';

    /**
     * @return string
     */
    public function title(): string
    {
        return match ($this) {
            self::MALE => 'Мужской',
            self::FEMALE => 'Женский',
        };
    }
}
