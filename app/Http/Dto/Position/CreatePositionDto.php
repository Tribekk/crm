<?php

namespace App\Http\Dto\Position;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class CreatePositionDto implements Arrayable
{
    use ArrayableDTO;

    public string $title;

    public bool $is_manager = false;
    public bool $is_analyst = false;
    public bool $is_curator = false;
    public bool $is_analyst_bo = false;
    public bool $is_curator_bo = false;
}
