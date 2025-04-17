<?php

namespace App\Http\Dto\Contact;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class Filter implements Arrayable
{
    use ArrayableDTO;

    public ?string $search = null;
}
