<?php

namespace App\Modules\Tasks\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Http\Requests\FinishTaskRequest;
use App\Modules\Tasks\Http\Requests\PauseTaskRequest;
use App\Modules\Tasks\Http\Requests\ReturnTaskRequest;
use App\Modules\Tasks\Http\Requests\StartTaskRequest;
use App\Modules\Tasks\Http\Requests\TaskActionRequest;
use App\Modules\Tasks\Service\Exceptions\UnacceptableStatusException;
use App\Modules\Tasks\Service\TaskStatusService;
use Illuminate\Http\JsonResponse;

class TaskStatusController extends Controller
{

    public function __construct(private readonly TaskStatusService $service)
    {
    }

    /**
     * Готова к работе
     *
     * @param StartTaskRequest $request
     *
     * @return JsonResponse
     * @throws UnacceptableStatusException
     */
    public function ready(TaskActionRequest $request): JsonResponse
    {
        $this->service->ready($request->getTask(), $request->getUserId());
        return ApiResponse::success();
    }

    /**
     * Взять в работу
     *
     * @param StartTaskRequest $request
     *
     * @return JsonResponse
     * @throws UnacceptableStatusException
     */
    public function start(StartTaskRequest $request): JsonResponse
    {
        $this->service->start($request->getTask(), $request->getUserId(), $request->message);
        return ApiResponse::success();
    }

    /**
     * На паузу
     *
     * @param PauseTaskRequest $request
     *
     * @return JsonResponse
     * @throws UnacceptableStatusException
     */
    public function pause(PauseTaskRequest $request): JsonResponse
    {
        $this->service->pause($request->getTask(), $request->getUserId(), $request->message);
        return ApiResponse::success();
    }


    /**
     * Завершена
     *
     * @param FinishTaskRequest $request
     *
     * @return JsonResponse
     * @throws UnacceptableStatusException
     */
    public function finish(FinishTaskRequest $request): JsonResponse
    {
        $this->service->finish($request->getTask(), $request->getUserId(), $request->message);
        return ApiResponse::success();
    }

    /**
     * Возвращена
     *
     * @param ReturnTaskRequest $request
     *
     * @return JsonResponse
     * @throws UnacceptableStatusException
     */
    public function return(ReturnTaskRequest $request): JsonResponse
    {
        $this->service->return($request->getTask(), $request->transform());
        return ApiResponse::success();
    }

    /**
     * Не актуальна
     *
     * @param ReturnTaskRequest $request
     *
     * @return JsonResponse
     * @throws UnacceptableStatusException
     */
    public function notRelevant(TaskActionRequest $request): JsonResponse
    {
        $this->service->notRelevant($request->getTask(), $request->getUserId());
        return ApiResponse::success();
    }

    /**
     * На проверке
     *
     * @param ReturnTaskRequest $request
     *
     * @return JsonResponse
     * @throws UnacceptableStatusException
     */
    public function check(TaskActionRequest $request): JsonResponse
    {
        $this->service->check($request->getTask(), $request->getUserId());
        return ApiResponse::success();
    }

    /**
     * На проверке
     *
     * @param ReturnTaskRequest $request
     *
     * @return JsonResponse
     * @throws UnacceptableStatusException
     */
    public function verified(TaskActionRequest $request): JsonResponse
    {
        $this->service->verified($request->getTask(), $request->getUserId());
        return ApiResponse::success();
    }

    /**
     * @return JsonResponse
     */
    public function statuses(): JsonResponse
    {
        $list = collect(TaskStatus::cases());
        return ApiResponse::success($list->map(fn(TaskStatus $status) => [
            'id' => $status->value,
            'title' => $status->getTitle(),
            'color' => $status->getColor(),
        ]));
    }
}
