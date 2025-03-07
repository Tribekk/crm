<?php

namespace App\Modules\Crm\Modules\Deal\Dto;

use App\Models\Base\Traits\ArrayableDTO;
use App\Modules\Crm\Modules\Base\Dto\AbstractUpdateDto;

class ChangeStateDto extends AbstractUpdateDto
{
    use ArrayableDTO;

    public string $board_id;
    public string $state;
}
