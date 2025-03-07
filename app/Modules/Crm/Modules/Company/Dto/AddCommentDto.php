<?php

namespace App\Modules\Crm\Modules\Company\Dto;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class AddCommentDto implements Arrayable
{
    use ArrayableDTO;

    public string $message;
    public string $userId;
}
