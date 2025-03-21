<?php

namespace App\Modules\Tasks\Dto\Request\List\Partials;

use App\Models\Base\Traits\ArrayableDTO;
use App\Modules\Tasks\Enums\TaskStatus;
use Illuminate\Contracts\Support\Arrayable;

class Filter implements Arrayable
{
    use ArrayableDTO;

    public ?string $search = null;
    public ?array $responsible = null;
    public ?array $author = null;
    public ?array $curator = null;
    public bool $closed24 = false;
    public bool $hasEstimate = false;
    public bool $hasPlannedFinishDate = false;
    public ?array $statuses = null;
    public ?DateRange $createdAt = null;
    public ?DateRange $startDate = null;
    public ?DateRange $plannedDate = null;
    public ?DateRange $finishDate = null;
    public ?string $type = null; // TaskType uuid
    public ?string $text = null;
    public ?bool $isViewed = null;
    public bool $isActive = false;
    public bool $isCheck = false;
    public bool $isClosed = false;
    public ?string $responsibleId = null;
    public ?string $authorId = null;
    public bool $hasError = false;
}
