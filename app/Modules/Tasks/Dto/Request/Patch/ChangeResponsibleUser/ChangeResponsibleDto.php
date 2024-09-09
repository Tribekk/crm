<?php

namespace App\Modules\Tasks\Dto\Request\Patch\ChangeResponsibleUser;

use App\Models\Base\Traits\ArrayableDTO;
use App\Modules\Tasks\Dto\Request\Patch\ChangeResponsibleUser\Partials\User;
use Illuminate\Contracts\Support\Arrayable;

class ChangeResponsibleDto implements Arrayable
{
    use ArrayableDTO;

    public User $responsibleUser;
    public string $message;
    public string $estimateString;
    public int $estimateInMinutes;
    public string $userId;
}
