<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * @method static AnketaSourceEnum YOBOX()
 * @method static AnketaSourceEnum YOROBOT()
 */
class AnketaSourceEnum extends Enum
{
    public const YOBOX = 'YOBOX';
    public const YOROBOT = 'YOROBOT';
}
