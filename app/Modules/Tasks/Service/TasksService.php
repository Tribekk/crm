<?php

namespace App\Modules\Tasks\Service;

use App\Models\Task;
use App\Models\User;
use App\Modules\Tasks\Dto\Request\Comments\AddCommentDto;
use App\Modules\Tasks\Dto\Request\Create\CreateTaskDto;
use App\Modules\Tasks\Events\TaskCommentAdded;
use App\Modules\Tasks\Events\TaskCreated;
use App\Modules\Tasks\Events\TaskReturned;
use App\Modules\Tasks\Events\TaskReturnedBack;
use App\Modules\Tasks\Events\TaskUpdated;
use App\Modules\Tasks\Repository\TaskRepository;
use App\Service\Broadcast\BroadcastCentrifugoService;
use Illuminate\Database\Eloquent\Model;

class TasksService
{
    public function __construct(
        private readonly TaskRepository             $taskRepository,
        private readonly StateManager               $stateManager,
        private readonly BroadcastCentrifugoService $centrifugoService,
    )
    {
    }

    public function createTask(CreateTaskDto $dto, ?Model $model = null): Task
    {
        $task = $this->taskRepository->create($dto, $model);
        event(new TaskCreated($task, $dto->authorId, $dto->message));
        return $task;
    }

    public function startTask(Task $task, string $userId, ?string $message = null): Task
    {
        if ($userId === $task->author_id) {
            event(new TaskReturnedBack($task, $userId, $message));
        }

        $task->stackEvent(new TaskUpdated($task, $userId, $message));
        return $this->stateManager->start($task);
    }

    public function pauseTask(Task $task, string $userId, string $message): Task
    {
        $task->stackEvent(new TaskUpdated($task, $userId, $message));
        return $this->stateManager->pause($task);
    }

    public function finishTask(Task $task, string $userId, string $message): Task
    {
        $task->stackEvent(new TaskUpdated($task, $userId, $message));
        return $this->stateManager->finish($task);
    }

    public function returnTask(Task $task, string $userId, string $message): Task
    {
        event(new TaskReturned($task, $userId, $message));

        $task->stackEvent(new TaskUpdated($task, $userId, $message));
        return $this->stateManager->return($task);
    }

    public function addComment(Task $task, AddCommentDto $dto): void
    {
        event(new TaskCommentAdded($task, $dto->user_id));

        $task->comments()->create($dto->toArray());
    }

    public function markAsViewed(Task $task, User $user): void
    {
        $task->markViewedBy($user);

        if ($task->isDirty()) {
            $task->save();

            $this->centrifugoService->sendPrivateToFront($user->id, ['action' => 'common/loadNonViewedTasks']);
        }
    }

    public function markAsNonViewed(Task $task, User $user): void
    {
        $task->markNonViewedBy($user);

        if ($task->isDirty()) {
            $task->save();

            $this->centrifugoService->sendPrivateToFront($user->id, ['action' => 'common/loadNonViewedTasks']);
        }
    }
}
