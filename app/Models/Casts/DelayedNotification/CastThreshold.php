<?php

namespace App\Models\Casts\DelayedNotification;

use App\Enums\DelayedNotificationThresholdEnum;
use App\Models\Casts\Contracts\AbstractCastEnum;

class CastThreshold extends AbstractCastEnum
{
    protected string $castClass = DelayedNotificationThresholdEnum::class;
}
