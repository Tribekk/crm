<?php

declare(strict_types=1);

namespace App\Enums;

use MyCLabs\Enum\Enum;

class AgentClientStateEnum extends Enum
{
    public const NON_VERIFIED = 0;
    public const VERIFIED = 1;
}
