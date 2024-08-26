<?php

namespace App\Http\Dto\Tasks\Request\List\Partials;

use App\Enums\Tasks\TaskStatus;
use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class Filter implements Arrayable
{
    use ArrayableDTO;

    public ?string $responsibleFio = null;
    public ?string $authorFio = null;
    public ?TaskStatus $status = null;
    public ?DateRange $createdAt = null;
    public ?DateRange $startDate = null;
    public ?DateRange $plannedDate = null;
    public ?DateRange $finishDate = null;
    public ?string $type = null; // TaskType uuid
    public ?string $text = null;
    public ?bool $isViewed = null;
}
