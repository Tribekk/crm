<?php

namespace App\Modules\Tasks\Dto\Request\Patch\ChangeHasError;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class ChangeHasErrorDto implements Arrayable
{
    use ArrayableDTO;

    public bool $hasError;
    public string $userId;
}
