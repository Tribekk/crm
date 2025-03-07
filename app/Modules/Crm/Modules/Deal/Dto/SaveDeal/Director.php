<?php

namespace App\Modules\Crm\Modules\Deal\Dto\SaveDeal;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class Director implements Arrayable
{
    use ArrayableDTO;

    public ?string $firstName = null;
    public ?string $lastName = null;
    public ?string $middleName = null;
    public ?string $position = null;
    public ?string $powerDocument = null;
}
