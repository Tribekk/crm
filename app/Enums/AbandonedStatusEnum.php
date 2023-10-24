<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * Class AbandonedStatusEnum
 *
 * @method static AbandonedStatusEnum FAIL()
 * @method static AbandonedStatusEnum SUCCESS()
 *
 * @method static AbandonedStatusEnum from($value)
 *
 * @package  App\Enums
 */
class AbandonedStatusEnum extends Enum
{
    private const SUCCESS = 1;
    private const FAIL = 0;
}
