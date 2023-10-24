<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

class AnketaSectionStatesEnum extends Enum
{
    /** Не проверен */
    public const DEFAULT = 0;
    
    /** Принято */
    public const ACCEPTED = 1;
    
    /** Не принято */
    public const FAIL = 2;
    
}
