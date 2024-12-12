<?php

namespace App\Http\Controllers\Api\Bids;

use App\BPMS\Bid\BidBpmGateway;
use App\Enums\Bid\BidStateEnum;
use App\Enums\BidStatusEnum;
use App\Enums\Project\BidConsiderationEnum;
use App\Http\ApiResponse;
use App\Http\Requests\Bid\BidStoreRequest;
use App\Models\User;
use App\Notifications\Events\ChangeBidStatusNotification;
use App\Service\Bid\Anketa\Fields\AnketaFieldsService;
use App\Service\Bid\BidService;
use App\Service\Bid\DTO\Create\BidDTO;
use App\Service\Bid\Filling\FillingSourceService;
use App\Service\Broadcast\BroadcastNotificationService;
use ClassTransformer\Exceptions\ClassNotFoundException;
use ClassTransformer\Hydrator;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use JsonException;
use ReflectionException;

/**
 * Class StoreController
 *
 * @package App\Http\Controllers
 */
final class StoreController
{
    /**
     * StoreController constructor.
     *
     * @param BidService $bidService
     */
    public function __construct(
        private readonly BidService $bidService,
    ) {
    }

    /**
     * Подача заявки
     *
     * @param BidStoreRequest $request
     *
     * @return JsonResponse
     * @throws ClassNotFoundException
     * @throws GuzzleException
     * @throws ReflectionException|JsonException
     */
    public function store(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $dto = (new Hydrator())->create(BidDTO::class, $request->all());

        /** Создаем заявки */
        $bid = $this->bidService->create($dto, $user);

        $bpm = new BidBpmGateway(BidStateEnum::CREATED);
        $nextProcess = $bpm->next();

        if ($nextProcess === BidStateEnum::QUESTIONNAIRE) {
            $bid->updateStatus(BidStatusEnum::DRAFT);
        }
        if ($nextProcess === BidStateEnum::CONSIDERATION) {
            $bid->updateStatus(BidStatusEnum::PASSED_TO_BANK);
            // Сокет: количество направленных заявок
            BroadcastNotificationService::bidPassedCountNotify($bid);
        }
        $bid->notify(new ChangeBidStatusNotification($bid));

        (new AnketaFieldsService())->refreshBidFields($bid);

        if (config('project.bid.consideration') === BidConsiderationEnum::LOCAL->value) {
            $bid->bank_slug = 'local';
            $bid->save();
        }
        $fillingSourceService = new FillingSourceService($bid);
        $fillingSourceService->fill();

        return ApiResponse::success([
            'action' => $nextProcess,
            'bidId' => $bid->id,
            'status' => $bid->status,
            'process' => $nextProcess,
        ]);
    }
}
