<?php

namespace App\Http\Resources\Bid;

use App\Enums\BidStatusEnum;
use App\Models\Bids\Bid;
use App\Service\Bid\Commission\Rates\Dto\ChooseRateDto;
use App\Service\Bid\Commission\Rates\RatesService;
use Illuminate\Http\Resources\Json\JsonResource;

class AttachedMultiBankBidResource extends JsonResource
{
    /**
     * @param $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        /** @var Bid $bid */
        $bid = $this->resource;

        $chooseRateDto = new ChooseRateDto();
        $chooseRateDto->userId = $bid->user->id;
        $chooseRateDto->contractType = $bid->contract_type;
        $chooseRateDto->bankSlug = $bid->bank_slug;
        $chooseRateDto->sum = $bid->exec_sum;


        $commission = [
            'tariffValue' => $bid->commission->tariff_value,
            'tariffType' => $bid->commission->tariff_type,
            'finalCommission' => $bid->commission->final_commission,
            'finalRewardPercent' => (float)($bid->commission->sub_rewards->agent->final_reward_percent ?? 0),
            'rewardExcessPercent' => (float)($bid->commission->sub_rewards->agent->reward_excess_percent ?? 0),
        ];

        return [
            'id' => $bid->id,
            'bankSlug' => $bid->bank_slug,
            'contractType' => $bid->contract_type,
            'commission' => (object)$commission,
            'numberRequest' => $bid->number_request,
            'statusTitle' => BidStatusEnum::from($bid->status)->getTitle(),
            'status' => $bid->status,
            'processingStatus' => $bid->processing_status,
            'finalCommission' => $bid->commission->final_commission,
            'scoringErrors' => $bid->postScoringResult->scoring_errors ?? [],
            /*'bankConfig' => [
                'isQuestionnaireSignable' => $bid->bankSource->integration_settings->questionnaire_signing,
                'isAbandoned' => $bid->bankSource->abandoned,
            ],*/
            'signingInfo' => [
                'link' => $bid->lastSigningLink->link ?? null,
                'destination' => $bid->lastSigningLink->destination ?? null,
            ],
            'isDetachedFromMultiBank' => $bid->is_detached_from_multi_bank,
            'isAutoOffer' => $bid->auto_offer,
        ];
    }

    public function getBankSlug(): string
    {
        /** @var Bid $bid */
        $bid = $this->resource;

        return $bid->bank_slug;
    }

}
