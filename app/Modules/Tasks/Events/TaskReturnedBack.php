<?php

namespace App\Modules\Tasks\Events;

use App\Events\Contracts\ModelEventInterface;
use App\Modules\Tasks\Dto\Request\ReturnTask\ReturnTaskDto;
use App\Modules\Tasks\Listeners\LogTaskReturned;
use App\Modules\Tasks\Listeners\NotifyOnReturn;
use App\Modules\Tasks\Listeners\NotifyOnReturnBack;
use App\Modules\Tasks\Models\Task;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * @see NotifyOnReturnBack
 * @see LogTaskReturned
 */
class TaskReturnedBack implements ModelEventInterface
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly Task   $task,
        public readonly ReturnTaskDto $dto,
    )
    {
    }

    public function getModel(): Task
    {
        return $this->task;
    }

    public function getCausedById(): string
    {
        return $this->dto->causerUserId;
    }
}
