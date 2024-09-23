<?php

namespace App\Crm\Modules\Deal\Http\Controllers;

use App\Core\Http\Resources\ArrayBasedResource;
use App\Crm\Models\CrmDeal;
use App\Crm\Modules\Base\Http\Resources\History\HistoryRecordResource;
use App\Crm\Modules\Base\Repository\UserRepository;
use App\Crm\Modules\Deal\Http\Requests\AddAttachmentsFromCloudRequest;
use App\Crm\Modules\Deal\Http\Requests\AddAttachmentsRequest;
use App\Crm\Modules\Deal\Http\Requests\AddCommentRequest;
use App\Crm\Modules\Deal\Http\Requests\ChangeStateRequest;
use App\Crm\Modules\Deal\Http\Requests\DealListRequest;
use App\Crm\Modules\Deal\Http\Requests\DeleteAttachmentsRequest;
use App\Crm\Modules\Deal\Http\Requests\SaveDealRequest;
use App\Crm\Modules\Deal\Http\Resources\AssignableUserResource;
use App\Crm\Modules\Deal\Http\Resources\AttachmentResource;
use App\Crm\Modules\Deal\Http\Resources\DealFullResource;
use App\Crm\Modules\Deal\Http\Resources\DealResource;
use App\Crm\Modules\Deal\Repository\DealRepository;
use App\Crm\Modules\Deal\Service\DealService;
use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Documents\DocumentFile;
use App\Modules\Tasks\Http\Requests\CreateTaskRequest;
use App\Modules\Tasks\Repository\TaskRawRepository;
use App\Modules\Tasks\Service\TasksService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class DealController extends Controller
{

    public function show(CrmDeal $deal): JsonResponse
    {
        return ApiResponse::success(new DealFullResource($deal));
    }

    public function createDeal(SaveDealRequest $request, DealService $dealService): JsonResponse
    {
        $deal = $dealService->create($request->toSaveDealDto());

        return ApiResponse::success(new DealFullResource($deal));
    }

    public function updateDeal(CrmDeal $deal, SaveDealRequest $request, DealService $dealService): JsonResponse
    {
        $deal = $dealService->update($deal, $request->toSaveDealDto());

        return ApiResponse::success(new DealFullResource($deal));
    }

    public function getDealAssignableUsers(UserRepository $repository): JsonResponse
    {
        return ApiResponse::success(AssignableUserResource::collection($repository->getAllEmployeesWithDepartments()));
    }

    public function list(DealListRequest $request, DealRepository $repository): JsonResponse
    {
        $result = $repository->paginateAllWithRelations(
            $request->filter,
            $request->page ?? null,
            $request->limit ?? null
        );
        return ApiResponse::success([
            'items' => DealResource::collection($result),
            'perPage' => $result->perPage(),
            'currentPage' => $result->currentPage(),
            'total' => $result->total(),
            'lastPage' => $result->lastPage(),
        ]);
    }

    public function changeState(
        CrmDeal            $deal,
        ChangeStateRequest $request,
        DealService        $dealService,
    ): JsonResponse
    {
        $dealService->changeState($deal, $request->toChangeStateDto());

        return ApiResponse::success();
    }

    public function deleteDeal(CrmDeal $deal, DealRepository $repository): JsonResponse
    {
        $repository->performDeleteById($deal->id);

        return ApiResponse::success();
    }

    public function getHistory(CrmDeal $deal, DealRepository $repository): JsonResponse
    {
        $history = $repository->getHistory($deal);

        return ApiResponse::success(HistoryRecordResource::collection($history));
    }

    public function addComment(CrmDeal $deal, AddCommentRequest $request, DealService $service): JsonResponse
    {
        $service->addComment($deal, $request->toAddCommentDto());

        return ApiResponse::success();
    }

    public function createTask(
        CrmDeal           $deal,
        CreateTaskRequest $request,
        TasksService      $service,
        TaskRawRepository $repository
    ): JsonResponse
    {
        $task = $service->createTask($request->transform(), $deal);

        return ApiResponse::success(new ArrayBasedResource($repository->find($task->id)));
    }

    public function getAttachments(CrmDeal $deal): JsonResponse
    {
        return ApiResponse::success(AttachmentResource::collection($deal->documents));
    }

    public function addAttachments(CrmDeal $deal, AddAttachmentsRequest $request, DealService $service): JsonResponse
    {
        $service->addAttachments($deal, $request->transform());

        return ApiResponse::success();
    }

    public function addAttachmentFromCloud(
        CrmDeal                        $deal,
        AddAttachmentsFromCloudRequest $request,
        DealService                    $service
    ): JsonResponse
    {
        $service->addAttachmentsFromCloud($deal, $request->transform());

        return ApiResponse::success();
    }

    public function deleteAttachments(CrmDeal $deal, DeleteAttachmentsRequest $request, DealService $service): JsonResponse
    {
        $service->deleteAttachments($deal, $request->transform());

        return ApiResponse::success();
    }

    public function download(CrmDeal $deal, DocumentFile $attachment)
    {
        return ApiResponse::download(Storage::disk('local')->path($attachment->path));
    }
}
