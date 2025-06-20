<?php

namespace App\Modules\Tasks\Dto\Request\Patch\ChangeMessage;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class ChangeMessageDto implements Arrayable
{
    use ArrayableDTO;

    public string $message;
    public string $userId;
}
