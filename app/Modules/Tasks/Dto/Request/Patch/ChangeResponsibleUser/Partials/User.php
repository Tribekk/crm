<?php

namespace App\Modules\Tasks\Dto\Request\Patch\ChangeResponsibleUser\Partials;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class User implements Arrayable
{
    use ArrayableDTO;

    public string $id;
}
