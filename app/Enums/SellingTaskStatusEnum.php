<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * @method static SellingTaskStatusEnum OPENED()
 * @method static SellingTaskStatusEnum FINISHED()
 */
class SellingTaskStatusEnum extends Enum
{
    public const OPENED = 'OPENED';
    public const FINISHED = 'FINISHED';
}
