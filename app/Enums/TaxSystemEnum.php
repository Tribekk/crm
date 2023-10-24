<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * Class TaxSystemEnum
 *
 * Системы налогообложения
 *
 * @method static TaxSystemEnum UNDEFINED() Не задана
 * @method static TaxSystemEnum OSN() ОСН
 * @method static TaxSystemEnum USN() УСН
 *
 * @method static TaxSystemEnum from($value)
 *
 * @package App\Enums
 */
class TaxSystemEnum extends Enum
{
    public const UNDEFINED = null;
   
    public const OSN = 'ОСН';
    
    public const USN = 'УСН';
}
