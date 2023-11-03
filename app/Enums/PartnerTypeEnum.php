<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * @method static PartnerTypeEnum BASE()
 * @method static PartnerTypeEnum YOBOX()
 * @method static PartnerTypeEnum YOROBOT()
 */
class PartnerTypeEnum extends Enum
{
    public const BASE = 'base';
    public const YOBOX = 'YOBOX';
    public const YOROBOT = 'yorobot';
}
