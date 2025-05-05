<?php

namespace App\Modules\Crm\Modules\Deal\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\File;
use App\Models\User;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmDealMailAttachment;
use App\Modules\Crm\Models\CrmDealSipuni;
use App\Modules\Crm\Modules\Base\Http\Resources\History\HistoryRecordResource;
use App\Modules\Crm\Modules\Deal\Http\Requests\Deal\AddAttachmentsFromCloudRequest;
use App\Modules\Crm\Modules\Deal\Http\Requests\Deal\AddAttachmentsRequest;
use App\Modules\Crm\Modules\Deal\Http\Requests\Deal\AddCommentRequest;
use App\Modules\Crm\Modules\Deal\Http\Requests\Deal\ChangeStateRequest;
use App\Modules\Crm\Modules\Deal\Http\Requests\Deal\CreateDealRequest;
use App\Modules\Crm\Modules\Deal\Http\Requests\Deal\DealsRequest;
use App\Modules\Crm\Modules\Deal\Http\Requests\Deal\DeleteAttachmentsRequest;
use App\Modules\Crm\Modules\Deal\Http\Requests\Deal\UpdateDealRequest;
use App\Modules\Crm\Modules\Deal\Http\Resources\AttachmentResource;
use App\Modules\Crm\Modules\Deal\Http\Resources\DealCallCollectionResource;
use App\Modules\Crm\Modules\Deal\Http\Resources\DealFullResource;
use App\Modules\Crm\Modules\Deal\Http\Resources\DealMailCollectionResource;
use App\Modules\Crm\Modules\Deal\Http\Resources\DealResource;
use App\Modules\Crm\Modules\Deal\Http\Resources\RelatedDealResource;
use App\Modules\Crm\Modules\Deal\Repository\DealListRepository;
use App\Modules\Crm\Modules\Deal\Repository\DealRepository;
use App\Modules\Crm\Modules\Deal\Service\DealCallService;
use App\Modules\Crm\Modules\Deal\Service\DealCommissionService;
use App\Modules\Crm\Modules\Deal\Service\DealMailService;
use App\Modules\Crm\Modules\Deal\Service\DealService;
use App\Modules\Tasks\Http\Requests\CreateTaskRequest;
use App\Modules\Tasks\Http\Resources\TaskResource;
use App\Modules\Tasks\Service\TasksService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DealController extends Controller
{
    /**
     * @param DealsRequest       $request
     * @param DealListRepository $repository
     *
     * @return JsonResponse
     */
    public function index(DealsRequest $request, DealListRepository $repository): JsonResponse
    {
        $criteria = $request->transform();
        $response = $repository->allByCriteria($criteria);
        return ApiResponse::success([
            'items' => DealResource::collection($response),
            'perPage' => $response->perPage(),
            'currentPage' => $response->currentPage(),
            'total' => $response->total(),
            'lastPage' => $response->lastPage(),
            'stat' => [
                'preliminaryBudget' => $repository->preliminaryBudgetSum($criteria),
                'count' => $repository->count($criteria),
            ],
        ]);
    }

    public function show(CrmDeal $deal): JsonResponse
    {
        return ApiResponse::success(new DealFullResource($deal));
    }

    public function createDeal(CreateDealRequest $request, DealService $dealService): JsonResponse
    {
        $deal = $dealService->create($request->toSaveDealDto());
        return ApiResponse::success(new DealFullResource($deal));
    }

    public function updateDeal(CrmDeal $deal, UpdateDealRequest $request, DealService $dealService): JsonResponse
    {
        $deal = $dealService->update($deal, $request->toSaveDealDto());
        return ApiResponse::success(new DealFullResource($deal));
    }

    public function recalculate(CrmDeal $deal): JsonResponse
    {
        (new DealCommissionService($deal))->recalculate();
        return ApiResponse::success();
    }

    public function related(CrmDeal $deal, DealRepository $repository): JsonResponse
    {
        return ApiResponse::success(RelatedDealResource::collection($repository->getRelated($deal)));
    }

    public function statistics(CrmDeal $deal, DealRepository $repository): JsonResponse
    {
        return ApiResponse::success($repository->getStatistics($deal));
    }

    public function mails(CrmDeal $deal, DealMailService $service): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        return ApiResponse::success([
            'list' => DealMailCollectionResource::collection($service->getMails($deal, $user)),
            'message' => $service->checkMails($deal)
        ]);
    }

    public function downloadMailAttachment(CrmDeal $deal, CrmDealMailAttachment $attachment): BinaryFileResponse
    {
        return ApiResponse::download(Storage::disk('local')->path($attachment->path));
    }

    public function calls(CrmDeal $deal, DealCallService $service): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        return ApiResponse::success([
            'list' => DealCallCollectionResource::collection($service->getCalls($deal, $user)),
            'message' => $service->checkCalls($deal)
        ]);
    }

    public function getAudio(CrmDeal $deal, CrmDealSipuni $call): BinaryFileResponse
    {
        return ApiResponse::download(Storage::disk('local')->path($call->path));
    }

    /**
     * Года, за которые были сделки
     *
     * @param DealRepository $repository
     *
     * @return JsonResponse
     */
    public function years(DealRepository $repository): JsonResponse
    {
        return ApiResponse::success($repository->getGroupByYear()->pluck('year'));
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
        $repository->deleteById($deal->id);
        return ApiResponse::success();
    }

    public function getHistory(CrmDeal $deal, DealRepository $repository): JsonResponse
    {
        $history = $repository->getHistory($deal);
        return ApiResponse::success(HistoryRecordResource::collection($history));
    }

    public function addComment(CrmDeal $deal, AddCommentRequest $request, DealService $service): JsonResponse
    {
        $service->addComment($deal, $request);

        return ApiResponse::success();
    }

    public function createTask(
        CrmDeal           $deal,
        CreateTaskRequest $request,
        TasksService $service
    ): JsonResponse
    {
        $task = $service->createTask($request->transform(), $deal);
        return ApiResponse::success(new TaskResource($task));
    }

    public function getAttachments(CrmDeal $deal): JsonResponse
    {
        return ApiResponse::success(AttachmentResource::collection($deal->files));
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

    public function download(CrmDeal $deal, File $attachment)
    {
        return ApiResponse::download(Storage::disk('local')->path($attachment->path));
    }
}
