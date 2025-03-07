<?php

namespace App\Modules\Crm\Modules\Deal\Dto;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class CreateDealDto implements Arrayable
{
    use ArrayableDTO;

    public string $company_id;
    public string $board_id;
    public string $responsible_user_id;
    public string $title;
    public float $sum;
    public string $state;
}
