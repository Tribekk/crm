<?php

namespace App\Models\Casts\Bid;

use App\Enums\UrgencyLevelEnum;
use App\Models\Casts\Contracts\AbstractCastEnum;

class CastUrgencyLevel extends AbstractCastEnum
{
    /**
     * Класс в который кастим значение
     *
     * @var string
     */
    protected string $castClass = UrgencyLevelEnum::class;

}
