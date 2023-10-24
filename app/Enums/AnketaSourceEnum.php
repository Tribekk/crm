<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * @method static AnketaSourceEnum YOFIN()
 * @method static AnketaSourceEnum YOROBOT()
 */
class AnketaSourceEnum extends Enum
{
    public const YOFIN = 'YOFIN';
    public const YOROBOT = 'YOROBOT';
}
