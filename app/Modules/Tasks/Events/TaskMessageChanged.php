<?php

namespace App\Modules\Tasks\Events;

use App\Events\Contracts\ModelEventInterface;
use App\Modules\Tasks\Dto\Request\Patch\ChangeMessage\ChangeMessageDto;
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
class TaskMessageChanged implements ModelEventInterface
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly Task             $task,
        public readonly ChangeMessageDto $dto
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
