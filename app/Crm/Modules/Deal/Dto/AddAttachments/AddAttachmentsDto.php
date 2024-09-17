<?php

namespace App\Crm\Modules\Deal\Dto\AddAttachments;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class AddAttachmentsDto implements Arrayable
{
    use ArrayableDTO;

    /** @var Attachment[] */
    public array $attachments = [];
}
