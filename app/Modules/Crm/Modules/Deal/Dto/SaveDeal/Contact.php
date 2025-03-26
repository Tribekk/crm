<?php

namespace App\Modules\Crm\Modules\Deal\Dto\SaveDeal;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class Contact implements Arrayable
{
    use ArrayableDTO;
    public ?string $id = null;
    public ?string $fio = null;
    public ?string $phone = null;
    public ?string $email = null;
}
