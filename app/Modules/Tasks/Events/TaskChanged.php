<?php

namespace App\Modules\Tasks\Events;

use App\Events\Contracts\ModelEventInterface;
use App\Modules\Tasks\Enums\EventType;
use App\Modules\Tasks\Events\Dto\TaskChangedDto;
use App\Modules\Tasks\Listeners\NotifyOnResponsibleChanged;
use App\Modules\Tasks\Models\Task;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * @see LogTaskUpdated
 * @see NotifyOnResponsibleChanged
 */
class TaskChanged implements ModelEventInterface
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly Task           $task,
        public readonly TaskChangedDto $dto
    )
    {
    }

    public function getModel(): Task
    {
        return $this->task;
    }

    public function getCausedById(): string
    {
        return $this->dto->initiatorId;
    }

    public function getEventType(): EventType
    {
        return $this->dto->eventType;
    }

    public function getChangedField(): string
    {
        return $this->dto->eventType->getChangedField();
    }
}
