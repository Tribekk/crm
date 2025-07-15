<?php

namespace App\Modules\History\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\History\Http\Resources\RecordResource;
use App\Modules\History\Repository\HistoryRepository;
use App\Modules\Tasks\Models\Task;
use Illuminate\Http\JsonResponse;

class TaskHistoryController extends Controller
{
    public function __construct(private readonly HistoryRepository $repository)
    {
    }

    /**
     * @param Task $task
     *
     * @return JsonResponse
     */
    public function index(Task $task): JsonResponse
    {
        $history = $this->repository->getByTask($task);
        return ApiResponse::success(RecordResource::collection($history));
    }
}
