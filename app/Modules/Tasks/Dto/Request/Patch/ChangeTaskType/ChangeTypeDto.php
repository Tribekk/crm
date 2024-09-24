<?php

namespace App\Modules\Tasks\Dto\Request\Patch\ChangeTaskType;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class ChangeTypeDto implements Arrayable
{
    use ArrayableDTO;

    public string $typeId;
    public string $userId;
}
