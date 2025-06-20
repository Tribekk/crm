<?php

namespace App\Modules\Tasks\Policies;

use App\Models\User;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Models\Task;
use Illuminate\Auth\Access\HandlesAuthorization;

class TaskPolicy
{
    use HandlesAuthorization;

    public function start(User $user, Task $task): bool
    {
        return $task->responsible_id === $user->id
            && $user->id === $task->lastUserIdInChain();
    }

    public function finish(User $user, Task $task): bool
    {
        return $task->responsible_id === $user->id
            && $user->id === $task->lastUserIdInChain();
    }

    public function pause(User $user, Task $task): bool
    {
        return $task->responsible_id === $user->id
            && $user->id === $task->lastUserIdInChain();
    }

    public function return(User $user, Task $task): bool
    {
        return $task->responsible_id === $user->id;
    }

    public function changeMessage(User $user, Task $task): bool
    {
        if ($task->author_id === $user->id && $task->status === TaskStatus::RETURNED) {
            return true;
        }
        if (!$user->hasPermissionTo('task.write') || !$user->hasPermissionTo('task.write.message')) {
            return false;
        }
        return $user->id === $task->author_id
            || $user->id === $task->author_leader_id
            || $user->id === $task->responsible_id
            || $user->id === $task->responsible_curator_id;
    }

    public function changeResponsible(User $user, Task $task): bool
    {
        if (!$user->hasPermissionTo('task.responsible.write')) {
            return false;
        }
        return $task->status === TaskStatus::NEW
            || $task->status === TaskStatus::READY
            || $task->status === TaskStatus::RETURNED
            || $user->hasPermissionTo('task.responsible.writeEver');
    }

    public function changeTaskType(User $user, Task $task): bool
    {
        return $task->status === TaskStatus::NEW
            || $task->status === TaskStatus::READY
            || $task->status === TaskStatus::RETURNED;
    }

    public function changeEstimate(User $user, Task $task): bool
    {
        return $task->status === TaskStatus::NEW
            || $task->status === TaskStatus::READY
            || $task->status === TaskStatus::RETURNED
            || $user->hasPermissionTo('task.estimate.writeEver');
    }

    public function changeHasError(User $user, Task $task): bool
    {
        return $user->hasPermissionTo('task.hasError');
    }

    public function changeIsUrgency(User $user, Task $task): bool
    {
        return ($task->status === TaskStatus::NEW
                || $task->status === TaskStatus::READY
                || $task->status === TaskStatus::RETURNED)
            && $user->hasAnyPermission(['task.isUrgency']);
    }
}
