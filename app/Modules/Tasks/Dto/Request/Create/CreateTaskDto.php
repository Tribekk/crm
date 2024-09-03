<?php

namespace App\Modules\Tasks\Dto\Request\Create;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class CreateTaskDto implements Arrayable
{
    use ArrayableDTO;

    public string $title;
    public string $message;
    public string $typeId;
    public string $authorId;
    public string $responsibleId;
    public string $plannedDate;
}
