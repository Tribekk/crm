<?php

namespace App\Http\Controllers\Api\Bids;

use App\Http\Requests\Bid\BidSaveRequest;
use App\Models\User;
use App\Models\Bids\Bid;
use App\Http\ApiResponse;
use App\ActivityEvents\BidEvent;
use App\Http\Resources\Bid\BidFullResource;
use App\Service\Bid\Anketa\Fields\AnketaFieldsService;
use App\Service\Bid\BidService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Repository\Bid\BidRepository;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\Bid\BidResources;
use App\Http\Requests\Bid\BidListRequest;
use App\Http\Resources\Bid\BidListResources;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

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
     * @param \App\Repository\Bid\BidRepository $bidRepository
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

        return ApiResponse::success( (new BidListResources($data))->status($status));
    }


    /**
     * @param Bid $bid
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Bid $bid, Request $request): JsonResponse
    {
        //(new AnketaFieldsService())->refreshBidFields($bid);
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
     * @param \App\Http\Requests\Bid\BidSaveRequest $request
     * @param \App\Models\Bid                       $bid
     * @param \App\Service\Bid\BidService           $service
     *
     * @return \Illuminate\Http\JsonResponse
     * @throws \Throwable
     */
    public function save(BidSaveRequest $request, Bid $bid, BidService $service): JsonResponse
    {
        BidEvent::saveBid($bid);
        $service->updateFull($bid, $request->all());

        return ApiResponse::success();
    }


    /**
     * @throws \ReflectionException
     * @throws \Exception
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
     * @return \Illuminate\Http\JsonResponse
     */
    public function turnFavorite(Bid $bid): JsonResponse
    {
        $bid->turnFavorite();
        return ApiResponse::success();
    }


    /**
     * Назначить менеджера на заявку
     *
     * @param \App\Models\Bid $bid
     * @param \App\Service\Bid\BankSelectionService $bankSelectionService
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function managerMe(Bid $bid): JsonResponse
    {
        $user = Auth::user();
        $bid->manager_id = $user->id;
        $bid->save();
        return ApiResponse::success(['managerFio' => $user->fio]);
    }

    /**
     * Снять менеджера с заявки
     *
     * @param \App\Models\Bid $bid
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function removeManager(Bid $bid): JsonResponse
    {
        $bid->manager_id = null;
        $bid->save();
        return ApiResponse::success();
    }

    /**
     * Назначить менеджера на заявку
     *
     * @param \App\Models\Bid $bid
     * @param \App\Service\Bid\BankSelectionService $bankSelectionService
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function curatorMe(Bid $bid): JsonResponse
    {
        $user = Auth::user();
        $bid->curator_id = $user->id;
        $bid->save();
        return ApiResponse::success(['bidCuratorFio' => $user->fio]);
    }

    /**
     * Снять менеджера с заявки
     *
     * @param \App\Models\Bid $bid
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function removeCurator(Bid $bid): JsonResponse
    {
        $bid->curator_id = null;
        $bid->save();
        return ApiResponse::success();
    }

    /**
     * @param Bid $bid
     * @param User $employee
     * @return JsonResponse|BinaryFileResponse
     */
    public function downloadLog(Bid $bid)
    {
        if (Storage::disk('local')->exists('bids/' . $bid->id . '/history.log')){
            return ApiResponse::download(Storage::disk('local')->path('bids/' . $bid->id . '/history.log'), 'Лог заявки ' . $bid->id . '.log');
        }
        return ApiResponse::notFound();
    }
}
