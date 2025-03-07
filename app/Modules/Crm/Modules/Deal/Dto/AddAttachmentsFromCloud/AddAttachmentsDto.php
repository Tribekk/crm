<?php

namespace App\Modules\Crm\Modules\Deal\Dto\AddAttachmentsFromCloud;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class AddAttachmentsDto implements Arrayable
{
    use ArrayableDTO;

    /** @var string[] */
    public array $sourceLocations = [];
}
