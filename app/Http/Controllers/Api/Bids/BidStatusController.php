<?php

namespace App\Http\Controllers\Api\Bids;

use App\Enums\DocumentTagEnum;
use App\Helpers\FileHelper;
use App\Http\Requests\Bid\Status\ProposeProjectRequest;
use App\Http\Requests\Bid\Status\ReturnToReworkRequest;
use App\Models\Bids\Bid;
use App\Http\ApiResponse;
use App\Models\User;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Http\Request;
use App\Enums\BidStatusEnum;
use App\ActivityEvents\BidEvent;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class BidStatusController extends Controller
{
    /**
     * @param Bid     $bid
     * @param Request $request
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

    /**
     * @param Bid $bid
     *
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
     *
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
     *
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
     *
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
     *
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
     * @param Bid     $bid
     * @param Request $request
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

        return ApiResponse::success();
    }

    /**
     * @param Bid $bid
     *
     * @return JsonResponse
     */
    public function passToBank(Bid $bid): JsonResponse
    {
        BidEvent::changeStatus($bid, BidStatusEnum::PASSED_TO_BANK);
        $bid->updateStatus(BidStatusEnum::PASSED_TO_BANK);
        return ApiResponse::success(['status' => $bid->fresh()->status]);
    }

    /**
     * Вернуть заявку на доработку
     *
     * @param Bid                   $bid
     * @param ReturnToReworkRequest $request
     *
     * @return JsonResponse
     */
    public function returnToRework(Bid $bid, ReturnToReworkRequest $request): JsonResponse
    {
        BidEvent::changeStatus($bid, BidStatusEnum::RETURNED_TO_REWORK);
        $bid->updateStatus(BidStatusEnum::RETURNED_TO_REWORK);
        $bid->extended->bank_comment = $request->comment;
        $bid->extended->save();
        return ApiResponse::success(['status' => $bid->fresh()->status]);
    }

    /**
     * Предложить проект
     *
     * @param Bid                   $bid
     * @param ProposeProjectRequest $request
     *
     * @return JsonResponse
     * @throws FileNotFoundException
     */
    public function proposeProject(Bid $bid, ProposeProjectRequest $request): JsonResponse
    {
        BidEvent::changeStatus($bid, BidStatusEnum::MATCHING);
        $bid->updateStatus(BidStatusEnum::MATCHING);

        $document = $bid->document($request->name);
        $document->remove()
            ->setTitle($document->title)
            ->unsign();

        $directory = "bids/{$bid->id}/documents";

        $fileName = FileHelper::generateBasenameWithStamp("{$document->name}.{$request->file->getClientOriginalExtension()}");

        $document
            ->applyTag(DocumentTagEnum::IS_ORIGINAL())
            ->putUploadedFile($directory . "/" . $fileName, $request->file)
            ->setComment($request->comment ?? null)
            ->save();

        return ApiResponse::success(['status' => $bid->fresh()->status]);
    }
}
