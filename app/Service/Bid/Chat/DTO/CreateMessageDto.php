<?php

declare(strict_types=1);

namespace App\Service\Bid\Chat\DTO;

use Carbon\Carbon;

class CreateMessageDto
{
    public string $userId;
    public string $message;
    public bool $withSign;
    public array $attachedFiles;
    public Carbon $date;
}
