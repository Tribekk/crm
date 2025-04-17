<?php

namespace App\Http\Dto\Contact;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class Sort implements Arrayable
{
    use ArrayableDTO;

    public string $direction = 'asc';
    public string $column = 'fio';
}

