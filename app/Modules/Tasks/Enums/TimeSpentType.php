<?php

namespace App\Modules\Tasks\Enums;

enum TimeSpentType: string
{
    case WORKING = 'WORKING';
    case OUT = 'OUT';
    case FREE = 'FREE';
}
