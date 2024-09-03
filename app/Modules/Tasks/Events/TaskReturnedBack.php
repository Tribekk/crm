<?php

namespace App\Modules\Tasks\Events;

use App\Events\Contracts\ModelEventInterface;
use App\Models\Task;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TaskReturnedBack implements ModelEventInterface
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly Task   $task,
        public readonly string $userId,
        public ?string         $message = null,
    )
    {
    }

    public function getModel(): Task
    {
        return $this->task;
    }

    public function getCausedById(): string
    {
        return $this->userId;
    }
}
