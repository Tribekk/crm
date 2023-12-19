<?php

namespace App\Http\Controllers\Api\Bids;

use App\Enums\BidProcessingStatusEnum;
use App\Http\Requests\Bid\HitTheRoadRequest;
use App\Http\Requests\Bid\Status\ReturnToReworkRequest;
use App\Http\Resources\Bid\AttachedMultiBankBidResourceCollection;
use App\Models\Bids\Bid;
use App\Http\ApiResponse;
use App\Models\User;
use App\Service\Bid\BidService;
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
     * @param Request $request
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

    /**
     * @param Bid $bid
     * @return JsonResponse
     */
    public function review(Bid $bid): JsonResponse
    {
        /** @var User $manager */
        $manager = auth()->user();

        BidEvent::changeStatus($bid, BidStatusEnum::REVIEW);
        $bid->status = BidStatusEnum::REVIEW;
        $bid->manager_id = $manager->id;
        $bid->save();

        return ApiResponse::success();
    }

    /**
     * @param Bid $bid
     * @return JsonResponse
     */
    public function proposalPreparation(Bid $bid): JsonResponse
    {
        BidEvent::changeStatus($bid, BidStatusEnum::PROPOSAL_PREPARATION);
        $bid->status = BidStatusEnum::PROPOSAL_PREPARATION;
        $bid->save();

        return ApiResponse::success();
    }

    /**
     * @param Bid $bid
     * @return JsonResponse
     */
    public function proposalSent(Bid $bid): JsonResponse
    {
        BidEvent::changeStatus($bid, BidStatusEnum::PROPOSAL_SENT);
        $bid->status = BidStatusEnum::PROPOSAL_SENT;
        $bid->save();

        return ApiResponse::success();
    }

    /**
     * @param Bid $bid
     * @return JsonResponse
     */
    public function proposalAccepted(Bid $bid): JsonResponse
    {
        BidEvent::changeStatus($bid, BidStatusEnum::PROPOSAL_ACCEPTED);
        $bid->status = BidStatusEnum::PROPOSAL_ACCEPTED;
        $bid->save();

        return ApiResponse::success();
    }

    /**
     * @param Bid $bid
     * @return JsonResponse
     */
    public function released(Bid $bid): JsonResponse
    {
        BidEvent::changeStatus($bid, BidStatusEnum::RELEASED);
        $bid->status = BidStatusEnum::RELEASED;
        $bid->save();

        return ApiResponse::success();
    }

    /**
     * @param Bid $bid
     * @param Request $request
     * @return JsonResponse
     */
    public function notActual(Bid $bid, Request $request): JsonResponse
    {
        BidEvent::changeStatus($bid, BidStatusEnum::CLIENT_DECLINED);
        $reason = $request->input('reason');
        $bid->status = BidStatusEnum::CLIENT_DECLINED;
        $bid->reasons_refusal = $reason;
        $bid->save();

        return ApiResponse::success();
    }

    /**
     * @param Bid $bid
     *
     * @return JsonResponse
     */
    public function passToBank(Bid $bid): JsonResponse
    {
        $bid->updateStatus(BidStatusEnum::PASSED_TO_BANK);
        return ApiResponse::success(['status' => $bid->fresh()->status]);
    }

    /**
     * Вернуть заявку на доработку
     *
     * @param Bid $bid
     * @param ReturnToReworkRequest $request
     * @return JsonResponse
     */
    public function returnToRework(Bid $bid, ReturnToReworkRequest $request): JsonResponse
    {
        $bid->updateStatus(BidStatusEnum::RETURNED_TO_REWORK);
        $bid->extended->bank_comment = $request->comment;
        $bid->extended->save();
        return ApiResponse::success(['status' => $bid->fresh()->status]);
    }

    /**
     * Направить заявку по её персональному пути
     *
     * @param Bid $bid
     * @param HitTheRoadRequest $request
     * @param BidService $bidService
     * @return JsonResponse
     */
    public function hitTheRoad(Bid $bid, HitTheRoadRequest $request, BidService $bidService): JsonResponse
    {
        $bids = new EloquentCollection([$bid]);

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
            if (
                !in_array($bidItem->bank_slug, $request->selectedBanks)
                && !$bidItem->is_detached_from_multi_bank
            ) {
                $bidItem->is_detached_from_multi_bank = true;
                $bidItem->save();
            }
        }

        $resourceBids = $bids;

        $resourceBids->load('postScoringResult', 'commission', 'lastSigningLink');

        return ApiResponse::success(
            [
                'processingStatus' => $bid->processing_status,
                'attachedBankSlugs' => new AttachedMultiBankBidResourceCollection($resourceBids, $bid),
            ]
        );

    }
}
