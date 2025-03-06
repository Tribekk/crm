<?php

namespace App\Modules\Tasks\Dto\Request\Patch\ChangeIsUrgency;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class ChangeIsUrgencyDto implements Arrayable
{
    use ArrayableDTO;

    public bool $isUrgency;
    public string $userId;
}
