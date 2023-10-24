<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * @method static PersonalDomainStatusEnum INITIAL()
 * @method static PersonalDomainStatusEnum PROCESSING()
 * @method static PersonalDomainStatusEnum CONFIRMED()
 */
class PersonalDomainStatusEnum extends Enum
{
    public const INITIAL = 'INITIAL';
    public const PROCESSING = 'PROCESSING';
    public const CONFIRMED = 'CONFIRMED';
}
