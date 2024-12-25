<?php

namespace App\Modules\Tasks\Dto\Request\ReturnTask;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class ReturnTaskDto implements Arrayable
{
    use ArrayableDTO;

    public ?string $message = null;
    public string $targetUserId;
    public string $causerUserId;
}
