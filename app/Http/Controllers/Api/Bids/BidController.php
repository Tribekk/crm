<?php

namespace App\Http\Controllers\Api\Bids;

use App\Enums\BidProcessingStatusEnum;
use App\Http\Requests\Bid\BidChangeAgentRequest;
use App\Http\Requests\Bid\BidChangeManagerRequest;
use App\Http\Requests\Bid\BidSaveRequest;
use App\Http\Requests\Bid\HitTheRoadRequest;
use App\Models\Bids\Bid;
use App\Http\ApiResponse;
use App\ActivityEvents\BidEvent;
use App\Http\Resources\Bid\BidFullResource;
use App\Models\User;
use App\Service\Bid\Anketa\Fields\AnketaFieldsService;
use App\Service\Bid\BidService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Repository\Bid\BidRepository;
use App\Http\Requests\Bid\BidListRequest;
use App\Http\Resources\Bid\BidListResources;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;

/**
 * Class BidController
 *
 * @package App\Http\Controllers
 */
final class BidController
{
    /**
     * BidController constructor.
     *
     * @param BidRepository $bidRepository
     */
    public function __construct(
        private BidRepository $bidRepository,
    )
    {
    }

    /**
     * Получение списка заявок
     *
     * @param BidListRequest $request
     *
     * @return JsonResponse
     */
    public function index(BidListRequest $request): JsonResponse
    {
        $filter = $request->toArray();
        // получаем заявки с учётом всего фильтра
        $data = $this->bidRepository->filter($filter)->getPaginate();

        // убираем статусы из фильтра
        unset($filter['filter']['statuses']);
        // получаем список статусов без учёта фильтра по ним
        $status = $this->bidRepository->newInstance()->filter($filter)->getGroupStatusesCount();

        return ApiResponse::success((new BidListResources($data))->status($status));
    }

    /**
     * @param Bid $bid
     * @param Request $request
     * @return JsonResponse
     */
    public function show(Bid $bid, Request $request): JsonResponse
    {
        // (new AnketaFieldsService())->refreshBidFields($bid);
        BidEvent::openBid($bid);
        $data = new BidFullResource($bid);

        # TODO: YF-401. Хак. Нужен для того чтобы после релиза в мастер заявках появились поля в анкете
        # TODO: YF-401. Нужно дропнуть этот блок после прогона миграции заполнения кеша мастер заявок
        # TODO: START КОСТЫЛЬ
        $service = new AnketaFieldsService();
        if ($bid->is_multi_bank_master_bid && !$service->isCacheCompleteForDisplayingBid($bid)) {
            $service->populateMasterBidCache($bid);
        }
        # TODO: END КОСТЫЛЬ

        return ApiResponse::success($data);
    }

    /**
     * @param BidSaveRequest $request
     * @param Bid $bid
     * @param BidService $service
     *
     * @return JsonResponse
     */
    public function save(BidSaveRequest $request, Bid $bid, BidService $service): JsonResponse
    {
        BidEvent::saveBid($bid);
        $service->updateFull($bid, $request->all());

        return ApiResponse::success();
    }


    /**
     * @throws Exception
     */
    public function delete(Bid $bid): JsonResponse
    {
        $bid->delete();

        return ApiResponse::success();
    }

    /**
     * Изменить указатель "Избранное"
     *
     * @param Bid $bid
     *
     * @return JsonResponse
     */
    public function turnFavorite(Bid $bid): JsonResponse
    {
        $bid->turnFavorite();
        return ApiResponse::success();
    }

    /**
     * Изменение менеджера по заявке
     *
     * @param Bid                     $bid
     * @param BidChangeManagerRequest $request
     *
     * @return JsonResponse
     */
    public function changeManager(Bid $bid, BidChangeManagerRequest $request): JsonResponse
    {
        $bid->manager_id = $request->manager_id;
        $bid->save();
        return ApiResponse::success();
    }

    /**
     * Изменение агента по заявке
     *
     * @param Bid                   $bid
     * @param BidChangeAgentRequest $request
     *
     * @return JsonResponse
     */
    public function changeAgent(Bid $bid, BidChangeAgentRequest $request): JsonResponse
    {
        $bid->user_id = $request->agent_id;
        $bid->save();
        return ApiResponse::success();
    }
}
