<?php

declare(strict_types=1);

namespace App\Http\Resources\Bid;

use App\Http\Resources\ChatMessages\ChatMessagesResource;
use App\Http\Resources\ChatMessages\ChatMessagesResourceCollection;
use App\Http\Resources\Entity\EntityFullResource;
use App\Models\Bids\Bid;
use Illuminate\Support\Facades\Config;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Helpers\HTMLHelper;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class BidResources
 *
 * Информация о заявке
 *
 * @mixin \App\Models\Bids\Bid
 *
 * @package App\Http\Resources\API
 * @author  yzen.dev
 */
class BidFullResource extends JsonResource
{
    /**
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        /** @var \App\Models\Bids\Bid $bid */
        $bid = $this->resource;

        $result = $bid->withoutRelations()->toArray();

        if ($bid->is_multi_bank_master_bid) {
            $bids = $bid->multiBankChildBids;
        } else if ($bid->multi_bank_parent_id !== null) {
            $bids = $bid->attachedMultiBankBids;
        } else {
            $bids = new Collection([$bid]);
        }

        $bids->load('postScoringResult', 'commission');

        /** @var Bid $currentBid */
        $currentBid = $bids->first(fn(Bid $bidItem) => $bidItem->id === $bid->id);

        $result['attachedBankSlugs'] = new AttachedMultiBankBidResourceCollection($bids, $bid);

        $result['attachedBids'] = $bid->getRelatedBids()
            ->map(fn (Bid $bid) => ['id' => $bid->id, 'numberRequest' => $bid->number_request])
            ->values();

        $result['extended'] = $bid->extended;
        $result['user'] = $bid->user;
        $result['agreeStock'] = $bid->user->agree_stock;
        $result['principal'] = EntityFullResource::make($bid->principal);
        $result['customer'] = $bid->customer;
        $result['chatMessages'] = new ChatMessagesResourceCollection($bid->chatMessages);
        $result['settings']['disable_certificate_validation'] = $bid->settings->disable_certificate_validation
            ?? Config::get('bids.disable_certificate_validation');

        $result['extended']['bank_comment'] = HTMLHelper::nl2br($result['extended']['bank_comment']);
        $result['scoringErrors'] = $currentBid->postScoringResult->scoring_errors ?? [];

        $result['meta'] = [
            'postscoring_info' => (object)($bid->meta?->postscoring_info?->toArray() ?? []),
        ];

        return $result;

    }

}
