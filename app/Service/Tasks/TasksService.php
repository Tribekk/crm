<?php

namespace App\Service\Tasks;

use App\Events\Tasks\TaskCommentAdded;
use App\Http\Dto\Tasks\Request\Comments\AddCommentDto;
use App\Events\Tasks\TaskCreated;
use App\Events\Tasks\TaskUpdated;
use App\Http\Dto\Tasks\Request\Create\CreateTaskDto;
use App\Models\Task;
use App\Models\User;
use App\Repository\Tasks\TaskRepository;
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
}
