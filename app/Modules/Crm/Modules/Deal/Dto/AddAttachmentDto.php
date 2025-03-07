<?php

namespace App\Modules\Crm\Modules\Deal\Dto;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class AddAttachmentDto implements Arrayable
{
    use ArrayableDTO;

    public string $originalBaseName;
    public string $content;
}
