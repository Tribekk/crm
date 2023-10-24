<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

class AnketaSectionsEnum extends Enum
{
    /** Информация о заявке */
    public const BID = 1;
    
    /** Данные заявителя */
    public const PRINCIPAL = 3;
    
    /** Учредители организации */
    public const SHAREHOLDERS = 9;
    
    /** Исполнительный орган */
    public const DIRECTOR = 10;
    
    /** Бенефициарные владельцы */
    public const BENEFICIARIES = 18;
    
    /** Балансы */
    public const BALANCES = 90;
    
    /** Лицензии заявителя */
    public const LICENSES = 666;
    
}
