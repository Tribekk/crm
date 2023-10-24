<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;
use App\Enums\Traits\ExtendedEnum;

/**
 * @method static FzEnum FZ44()
 * @method static FzEnum FZ185()
 * @method static FzEnum FZ223()
 */
class FzEnum extends Enum
{
    use ExtendedEnum;
    
    public const FZ44 = '44-ФЗ';
    public const FZ185 = '185-ФЗ';
    public const FZ223 = '223-ФЗ';
}