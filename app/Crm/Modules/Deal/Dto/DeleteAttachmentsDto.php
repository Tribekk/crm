<?php

namespace App\Crm\Modules\Deal\Dto;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class DeleteAttachmentsDto implements Arrayable
{
    use ArrayableDTO;

    /** @var string[] */
    public array $attachmentIds = [];
}
