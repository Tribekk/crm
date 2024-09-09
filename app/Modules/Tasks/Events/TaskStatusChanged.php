<?php

namespace App\Modules\Tasks\Events;

use App\Events\Contracts\ModelEventInterface;
use App\Modules\Tasks\Models\Task;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TaskStatusChanged implements ModelEventInterface
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly Task    $task,
        public readonly string  $userId,
        public readonly ?string $message = null,
    )
    {
    }

    public function getModel(): Model
    {
        return $this->task;
    }

    public function getCausedById(): string
    {
        return $this->userId;
    }
}
