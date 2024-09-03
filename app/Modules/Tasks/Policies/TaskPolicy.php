<?php

namespace App\Modules\Tasks\Policies;

use App\Models\Task;
use App\Models\User;
use App\Modules\Tasks\Enums\TaskStatus;
use Illuminate\Auth\Access\HandlesAuthorization;

class TaskPolicy
{
    use HandlesAuthorization;

    public function start(User $user, Task $task): bool
    {
        if ($task->responsible_id === $user->id) {
            return true;
        }

        return $task->author_id === $user->id && $task->status === TaskStatus::RETURNED;
    }

    public function finish(User $user, Task $task): bool
    {
        return $task->responsible_id === $user->id;
    }

    public function pause(User $user, Task $task): bool
    {
        return $task->responsible_id === $user->id;
    }

    public function return(User $user, Task $task): bool
    {
        return $task->responsible_id === $user->id;
    }
}
