<?php

namespace App\Modules\Crm\Modules\Deal\Dto\AddAttachments;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class Attachment implements Arrayable
{
    use ArrayableDTO;

    public string $originalBaseName;
    public string $content;
}
