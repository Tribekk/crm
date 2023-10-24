<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;
use App\Enums\Traits\WithTitle;
use App\Enums\Contracts\HasTitle;

/**
 * @method static BankAgreementTargetEnum INTEGRATOR()
 * @method static BankAgreementTargetEnum INTEGRATOR_M()
 */
class BankAgreementTargetEnum extends Enum implements HasTitle
{
    use WithTitle;
    
    public const INTEGRATOR = 'INTEGRATOR';
    public const INTEGRATOR_M = 'INTEGRATOR_M';
    
    /**
     * @var array|string[]
     */
    public static array $titles = [
        self::INTEGRATOR => 'ООО "Интегратор"',
        self::INTEGRATOR_M => 'ООО "Интегратор М"',
    ];
    
    /**
     * @return string
     */
    public function getLowerCaseValue(): string
    {
        return strtolower($this->getValue());
    }
}
