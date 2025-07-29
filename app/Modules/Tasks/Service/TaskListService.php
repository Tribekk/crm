<?php

namespace App\Modules\Tasks\Service;

use App\Models\User;
use App\Modules\Crm\Modules\Deal\Dto\Criteria\CriteriaCursorDto;
use App\Modules\Crm\Modules\Deal\Dto\Criteria\CriteriaPaginatorDto;
use App\Modules\Tasks\Dto\Request\Create\CreateTaskDto;
use App\Modules\Tasks\Dto\Request\List\CriteriaDto;
use App\Modules\Tasks\Dto\Request\Patch\ChangeHasError\ChangeHasErrorDto;
use App\Modules\Tasks\Dto\Request\Patch\ChangeIsUrgency\ChangeIsUrgencyDto;
use App\Modules\Tasks\Dto\Request\Patch\ChangeMessage\ChangeMessageDto;
use App\Modules\Tasks\Dto\Request\Patch\ChangeTaskType\ChangeTypeDto;
use App\Modules\Tasks\Enums\EventType;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Events\Dto\TaskChangedDto;
use App\Modules\Tasks\Events\TaskChanged;
use App\Modules\Tasks\Events\TaskCreated;
use App\Modules\Tasks\Events\TaskHasErrorChanged;
use App\Modules\Tasks\Events\TaskIsUrgencyChanged;
use App\Modules\Tasks\Events\TaskMessageChanged;
use App\Modules\Tasks\Events\TaskTypeChanged;
use App\Modules\Tasks\Http\Requests\GetTaskListRequest;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Repository\TaskListRepository;
use App\Modules\Tasks\Repository\TaskRepository;
use App\Modules\Tasks\Service\Exceptions\UnacceptableStatusException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

readonly class TaskListService
{
    public function __construct(private TaskListRepository $repository)
    {
    }

    public function getList(GetTaskListRequest $request): array
    {
        $response = $this->repository->allByCriteriaPaginator($request->transform());
        return [
            'items' => $response->items(),
            'perPage' => $response->perPage(),
            'currentPage' => $response->currentPage(),
            'total' => $response->total(),
            'lastPage' => $response->lastPage(),
            'stat' => $this->getStat($request->transform()),
        ];
    }

    private function getStat(CriteriaDto $criteria): array
    {
        return [
            'estimateInMinutes' => $this->repository->estimateInMinutesSum($criteria),
        ];
    }
}
