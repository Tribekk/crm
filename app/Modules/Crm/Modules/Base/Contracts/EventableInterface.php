<?php

namespace App\Modules\Crm\Modules\Base\Contracts;

use Illuminate\Database\Eloquent\Relations\MorphMany;

interface EventableInterface
{
    public function events(): MorphMany;
}
