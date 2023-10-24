<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * @method static PartnerTypeEnum BASE()
 * @method static PartnerTypeEnum YOFIN()
 * @method static PartnerTypeEnum YOROBOT()
 */
class PartnerTypeEnum extends Enum
{
    public const BASE = 'base';
    public const YOFIN = 'yofin';
    public const YOROBOT = 'yorobot';
}
