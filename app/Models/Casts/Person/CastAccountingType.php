<?php

namespace App\Models\Casts\Person;

use App\Enums\AccountingTypeEnum;
use App\Models\Casts\Contracts\AbstractCastEnum;

class CastAccountingType extends AbstractCastEnum
{
    /**
     * @var string
     */
    protected string $castClass = AccountingTypeEnum::class;
}
