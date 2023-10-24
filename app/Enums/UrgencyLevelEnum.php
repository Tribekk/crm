<?php

namespace App\Enums;

enum UrgencyLevelEnum: string
{

    case DEFAULT = 'DEFAULT';
    case LEVEL_01 = 'LEVEL_01';
    case LEVEL_02 = 'LEVEL_02';
    case LEVEL_03 = 'LEVEL_03';


    /**
     * @return string
     */
    public function title(): string
    {
        return match ($this) {
            self::DEFAULT => 'Мужской',
            self::LEVEL_01 => 'Срочная',
            self::LEVEL_02 => 'Очень срочная',
            self::LEVEL_03 => 'Наивысшая срочность',
        };
    }
}
