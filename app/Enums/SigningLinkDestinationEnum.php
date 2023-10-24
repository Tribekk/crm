<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * @method static SigningLinkDestinationEnum YOFIN()
 * @method static SigningLinkDestinationEnum EXTERNAL()
 */
class SigningLinkDestinationEnum extends Enum
{
    public const YOFIN = 'YOFIN';
    public const EXTERNAL = 'EXTERNAL';
}