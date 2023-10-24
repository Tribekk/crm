<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * @method static SellingTaskTypeEnum CLIENT()          Клиентская задача
 * @method static SellingTaskTypeEnum MANAGER()         Менеджераская задача
 */
class SellingTaskTypeEnum extends Enum
{
    public const CLIENT = 'CLIENT';
    public const MANAGER = 'MANAGER';
}
