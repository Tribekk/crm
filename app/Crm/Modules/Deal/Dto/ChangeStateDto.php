<?php

namespace App\Crm\Modules\Deal\Dto;

use App\Crm\Modules\Base\Dto\AbstractUpdateDto;
use App\Models\Base\Traits\ArrayableDTO;

class ChangeStateDto extends AbstractUpdateDto
{
    use ArrayableDTO;

    public string $board_id;
    public string $state;
}
