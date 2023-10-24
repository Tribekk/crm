<?php

namespace App\Enums;

use Illuminate\Support\Str;
use App\Enums\Traits\WithTitle;
use App\Enums\Contracts\HasTitle;

/**
 * Семейное положение
 *
 * @method static MaritalStatusEnum WIDOW() Вдовец/Вдова
 * @method static MaritalStatusEnum DELUTED() Разведен/Разведена
 * @method static MaritalStatusEnum UNMARRIED() Холост/Незамужем
 * @method static MaritalStatusEnum CIVIL_MARRIAGE() Гражданский брак
 * @method static MaritalStatusEnum MARRIED() Женат/Замужем
 */
class MaritalStatusEnum extends AbstractEnum implements HasTitle
{
    use WithTitle;
    
    public const WIDOW = 'WIDOW';
    public const DELUTED = 'DELUTED';
    public const UNMARRIED = 'UNMARRIED';
    public const CIVIL_MARRIAGE = 'CIVIL_MARRIAGE';
    public const MARRIED = 'MARRIED';
    
    /**
     * @var array|string[]
     */
    public static array $titles = [
        self::WIDOW => 'Вдовец/Вдова',
        self::DELUTED => 'Разведен(а)',
        self::UNMARRIED => 'Холост/Незамужем',
        self::CIVIL_MARRIAGE => 'Гражданский брак',
        self::MARRIED => 'Женат/Замужем',
    ];
    
    /**
     * @return string|null
     * e.g. CIVIL_MARRIAGE -> CivilMarriage
     */
    public function toStudlyCase(): string|null
    {
        if ($this->equals(self::UNKNOWN())) {
            return null;
        }
        return Str::of($this->getValue())->lower()->studly();
    }
    
}
