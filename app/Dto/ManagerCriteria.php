<?php

namespace App\Dto;

use App\Enums\Criteria\UserCriteriaTypeEnum;
use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class ManagerCriteria implements Arrayable
{
    use ArrayableDTO;
    public UserCriteriaTypeEnum $type;
    public array $selected = [];
}
