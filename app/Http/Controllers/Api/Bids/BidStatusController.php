<?php

namespace App\Http\Controllers\Api\Bids;

use App\Enums\BidProcessingStatusEnum;
use App\Http\Requests\Bid\HitTheRoadRequest;
use App\Http\Resources\Bid\AttachedMultiBankBidResourceCollection;
use App\Jobs\DigitalFace\UpdateDocumentsJob;
use App\Jobs\DigitalFace\UpdateQuestionnaireJob;
use App\Jobs\MultiBank\PostScoringJob;
use App\Models\Bids\Bid;
use App\Http\ApiResponse;
use App\Models\User;
use App\Service\Bid\BidService;
use App\Service\DigitalFace\Config\DigitalFaceAttribute;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\Request;
use App\Enums\BidStatusEnum;
use App\ActivityEvents\BidEvent;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Service\Bid\Anketa\Fields\AnketaFieldsService;

class BidStatusController extends Controller
{
    /**
     * @param Bid $bid
     * @param AnketaFieldsService $service
     *
     * @return JsonResponse
     */
    public function decline(Bid $bid, Request $request): JsonResponse
    {
        BidEvent::changeStatus($bid, BidStatusEnum::BANK_DECLINED);
        $reason = $request->input('comment');
        $bid->status = BidStatusEnum::BANK_DECLINED;
        $bid->reasons_refusal = $reason;
        $bid->save();

        return ApiResponse::success();
    }

    public function review(Bid $bid, Request $request): JsonResponse
    {
        BidEvent::changeStatus($bid, BidStatusEnum::REVIEW);
        $bid->status = BidStatusEnum::REVIEW;
        $bid->save();

        return ApiResponse::success();
    }

    /**
     * @param Bid $bid
     * @param AnketaFieldsService $service
     *
     * @return JsonResponse
     */
    public function notActual(Bid $bid, Request $request): JsonResponse
    {
        BidEvent::changeStatus($bid, BidStatusEnum::CLIENT_DECLINED);
        $reason = $request->input('reason');
        $bid->status = BidStatusEnum::CLIENT_DECLINED;
        $bid->reasons_refusal = $reason;
        $bid->save();
        //SourceFacadeFactory::get($bid->bank_slug)->bidNotActual($bid->external_id, $reason);

        return ApiResponse::success();
    }

    /**
     * @param \App\Models\Bid $bid
     * @param HitTheRoadRequest $request
     *
     * @return JsonResponse
     */
    public function hitTheRoad(Bid $bid, HitTheRoadRequest $request, BidService $bidService): JsonResponse
    {
        $bids = new EloquentCollection([$bid]);

        // обновляем анкету в цифровом профиле
        if (config('services.work_df')) {
            UpdateQuestionnaireJob::dispatch($bid->id, DigitalFaceAttribute::WEIGHT_LOW);
            UpdateDocumentsJob::dispatch($bid->id, DigitalFaceAttribute::WEIGHT_LOW);
        }

        /** @var User $user */
        $user = auth()->user();

        if ($bid->is_multi_bank_master_bid) {
            $bid->processing_status = BidProcessingStatusEnum::WAITING_FOR_BANK();
            $bid->selected_banks = $request->selectedBanks;
            $bid->save();
            $bidService->applyPostScoringStartStamp($bid);
        }

        if ($bid->is_multi_bank_master_bid) {
            $bids = $bid->multiBankChildBids;
        }

        foreach ($bids as $bidItem) {
            if (!in_array($bidItem->bank_slug, $request->selectedBanks)) {
                $bidItem->is_detached_from_multi_bank = true;
                $bidItem->save();
                continue;
            }

            # TODO: YF-401. Вынести в сервис либо фасад
            if (!$user->can('invokePostScore', $bidItem)) {
                throw new \RuntimeException(
                    sprintf(
                        'Заявка %d. Попытка вызвать постскоринг в статусе %d, субстатусе %s',
                        $bidItem->id, $bidItem->status, $bidItem->processing_status
                    )
                );
            }

            if ($bidItem->postScoringResult()->exists()) {
                $bidItem->postScoringResult->reset()->save();
            }

            $bidItem->processing_status = BidProcessingStatusEnum::WAITING_FOR_BANK();
            $bidItem->save();

            $bidService->applyPostScoringStartStamp($bidItem);

            PostScoringJob::dispatch($bidItem->id, $bid->id, $user->id);
        }

        $resourceBids = $bids;
        if ($bid->isChildMultiBankBid()) {
            $resourceBids = $bid->attachedMultiBankBids;
        }

        $resourceBids->load('postScoringResult', 'bankSource', 'commission', 'lastSigningLink');

        return ApiResponse::success(
            [
                'processingStatus' => $bid->processing_status,
                'attachedBankSlugs' => new AttachedMultiBankBidResourceCollection($resourceBids, $bid),
            ]
        );
    }

}
