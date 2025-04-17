<?php

namespace App\Http\Dto\Contact;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class Paginate implements Arrayable
{
    use ArrayableDTO;

    public ?int $limit = null;
    public ?int $page = null;
}
