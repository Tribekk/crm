<?php

namespace App\Modules\Tasks\Events;

use App\Events\Contracts\ModelEventInterface;
use App\Modules\Tasks\Dto\Request\Patch\ChangeIsUrgency\ChangeIsUrgencyDto;
use App\Modules\Tasks\Listeners\LogTaskUpdated;
use App\Modules\Tasks\Listeners\NotifyOnResponsibleChanged;
use App\Modules\Tasks\Models\Task;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * @see LogTaskUpdated
 * @see NotifyOnResponsibleChanged
 */
class TaskIsUrgencyChanged implements ModelEventInterface
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly Task               $task,
        public readonly ChangeIsUrgencyDto $dto
    )
    {
    }

    public function getModel(): Task
    {
        return $this->task;
    }

    public function getCausedById(): string
    {
        return $this->dto->userId;
    }
}
