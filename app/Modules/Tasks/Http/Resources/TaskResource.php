<?php

namespace App\Modules\Tasks\Http\Resources;

use App\Models\User;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Repository\TaskRepository;
use App\Modules\Tasks\Service\EstimateParser;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Config;

class TaskResource extends JsonResource
{
    public function __construct(
        private readonly Task $task,
    )
    {
        parent::__construct($task);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->task->id,
            'createdAt' => $this->task->created_at,
            'messageUpdatedAt' => $this->task->message_updated_at,
            'responsibleDate' => $this->task->responsible_date,
            'startDate' => $this->task->start_date,
            'plannedStartDate' => $this->task->planned_start_date,
            'finishDate' => $this->task->finish_date,
            'plannedFinishDate' => $this->task->planned_finish_date,
            'plannedDate' => $this->task->planned_date,
            'author' => new TaskUserResource($this->task->author),
            'leader' => new TaskUserResource($this->task->authorLeader),
            'curatorUser' => new TaskUserResource($this->task->responsibleCuratorUser),
            'responsibleUser' => $this->getResponsibleUser($this->task->responsibleUser),
            'countedTimeSpentInSeconds' => $this->task->times->counted ?? 0,
            'countedTimeSpentString' => (new EstimateParser())->toString($this->task->times->counted ?? 0),
            'estimateInMinutes' => $this->task->estimate_in_minutes,
            'estimateString' => (new EstimateParser())->toString($this->task->estimate_in_minutes * 60),
            'timeSpentInSeconds' => $this->task->getExecutingTimesInSeconds(),
            'timeSpentString' => (new EstimateParser())->toString($this->task->getExecutingTimesInSeconds()),
            'stopwatch' => (new EstimateParser())->stopwatch($this->task->getExecutingTimesInSeconds()),
            'hasError' => $this->task->has_error,
            'isUrgency' => $this->task->is_urgency,
            'userChain' => $this->task->user_chain,
            'lastUserIdInChain' => collect($this->task->user_chain)->last(),
            'message' => $this->task->message,
            'status' => $this->task->status->value,
            'title' => $this->task->title,
            'type' => new TaskTypeResource($this->task->type),
            'target' => new TaskTargetResource($this->task),
        ];
    }

    /**
     * @param User|null $user
     *
     * @return array
     */
    private function getResponsibleUser(User|null $user): array
    {
        $result = [
            'fio' => $user->fio ?? null,
            'id' => $user->id ?? null
        ];
        if (!$user) {
            return $result;
        }
        $lunch = $user->getLunchToday();
        return array_merge($result, [
            'lunch' => $lunch,
            'checkTask' => (new TaskRepository(new Task()))->getCheckTaskByResponsible($user->id),
            'verifiedTask' => (new TaskRepository(new Task()))->getVerifiedTaskByResponsible($user->id),
            'restLunch' => ($lunch && !$lunch->finished_at)
                ? Config::get('work-process.lunch-duration') - $lunch->inSeconds()
                : null,
            'useTimer' => $user->hasPermissionTo('task.useTimer'),
            'useEstimate' => $user->hasPermissionTo('task.useEstimate'),
        ]);
    }
}
