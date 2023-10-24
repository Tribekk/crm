<?php

namespace App\Models\Casts\Person;

use App\Enums\MaritalStatusEnum;
use App\Models\Casts\Contracts\AbstractCastEnum;

class CastMaritalStatus extends AbstractCastEnum
{
    /**
     * @var string
     */
    protected string $castClass = MaritalStatusEnum::class;
}
