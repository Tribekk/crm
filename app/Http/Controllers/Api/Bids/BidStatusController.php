<?php

namespace App\Http\Controllers\Api\Bids;

use App\Enums\DocumentTagEnum;
use App\Helpers\FileHelper;
use App\Http\Requests\Bid\Status\ClientDeclineRequest;
use App\Http\Requests\Bid\Status\DeclineRequest;
use App\Http\Requests\Bid\Status\ProposeProjectRequest;
use App\Http\Requests\Bid\Status\ReturnToReworkRequest;
use App\Models\Bids\Bid;
use App\Http\ApiResponse;
use App\Models\User;
use App\Service\Bid\BidStatus\BidStatusService;
use ClassTransformer\Exceptions\ClassNotFoundException;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Http\Request;
use App\Enums\BidStatusEnum;
use App\ActivityEvents\BidEvent;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class BidStatusController extends Controller
{
    /**
     * @param BidStatusService $service
     */
    public function __construct(
        private readonly BidStatusService $service
    )
    {

    }

    /**
     * Направлена
     *
     * @param Bid $bid
     *
     * @return JsonResponse
     */
    public function passedToBank(Bid $bid): JsonResponse
    {
        return ApiResponse::success($this->service->passedToBank($bid));
    }

    /**
     * Рассмотрение
     *
     * @param Bid $bid
     *
     * @return JsonResponse
     */
    public function review(Bid $bid): JsonResponse
    {
        /** @var User $manager */
        $manager = auth()->user();
        return ApiResponse::success($this->service->review($bid, $manager));
    }

    /**
     * Подготовка условий
     *
     * @param Bid $bid
     *
     * @return JsonResponse
     */
    public function proposalPreparation(Bid $bid): JsonResponse
    {
        return ApiResponse::success($this->service->proposalPreparation($bid));
    }

    /**
     * Одобрено
     *
     * @param Bid $bid
     *
     * @return JsonResponse
     */
    public function proposalSent(Bid $bid): JsonResponse
    {
        return ApiResponse::success($this->service->proposalSent($bid));
    }

    /**
     * Принята
     *
     * @param Bid $bid
     *
     * @return JsonResponse
     */
    public function proposalAccepted(Bid $bid): JsonResponse
    {
        return ApiResponse::success($this->service->proposalAccepted($bid));
    }

    /**
     * Выдана
     *
     * @param Bid $bid
     *
     * @return JsonResponse
     */
    public function released(Bid $bid): JsonResponse
    {
        return ApiResponse::success($this->service->released($bid));
    }

    /**
     * Доработка
     *
     * @param Bid                   $bid
     * @param ReturnToReworkRequest $request
     *
     * @return JsonResponse
     */
    public function returnToRework(Bid $bid, ReturnToReworkRequest $request): JsonResponse
    {
        return ApiResponse::success($this->service->returnToRework($bid, $request->comment));
    }

    /**
     * Предложен проект
     *
     * @param Bid                   $bid
     * @param ProposeProjectRequest $request
     *
     * @return JsonResponse
     * @throws ClassNotFoundException
     */
    public function matching(Bid $bid, ProposeProjectRequest $request): JsonResponse
    {
        return ApiResponse::success($this->service->matching(
            $bid,
            $request->name,
            $request->files,
        ));
    }

    /**
     * Отказ банка
     *
     * @param Bid            $bid
     * @param DeclineRequest $request
     *
     * @return JsonResponse
     */
    public function decline(Bid $bid, DeclineRequest $request): JsonResponse
    {
        return ApiResponse::success($this->service->decline($bid, $request->reason));
    }

    /**
     * Неактуальна (отказ клиента)
     *
     * @param Bid                  $bid
     * @param ClientDeclineRequest $request
     *
     * @return JsonResponse
     */
    public function clientDecline(Bid $bid, ClientDeclineRequest $request): JsonResponse
    {
        return ApiResponse::success($this->service->clientDecline($bid, $request->reason));
    }

    /**
     * Удалить заявку
     *
     * @param Bid $bid
     *
     * @return JsonResponse
     */
    public function removed(Bid $bid): JsonResponse
    {
        return ApiResponse::success($this->service->removed($bid));
    }
}
