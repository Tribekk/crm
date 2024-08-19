<?php

namespace App\Crm\Modules\Deal\Dto\SaveDeal;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;
use ClassTransformer\Attributes\ConvertArray;

class Contact implements Arrayable
{
    use ArrayableDTO;

    public ?string $id = null;
    public ?string $fio = null;
    #[ConvertArray(Value::class)]
    public array $phones = [];
    #[ConvertArray(Value::class)]
    public array $emails = [];
    public ?string $position = null;
}
