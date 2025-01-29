<?php

declare(strict_types=1);

namespace App\Http\Resources\Bid;

use App\Helpers\HTMLHelper;
use App\Http\Resources\ChatMessages\ChatMessagesResourceCollection;
use App\Http\Resources\Entity\EntityFullResource;
use App\Models\Bids\Bid;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Config;

/**
 * Class BidResources
 *
 * Информация о заявке
 *
 * @mixin Bid
 *
 * @package App\Http\Resources\API
 * @author  yzen.dev
 */
class BidFullResource extends JsonResource
{
    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        /** @var Bid $bid */
        $bid = $this->resource;

        $result = $bid->withoutRelations()->toArray();

        $bids = new Collection([$bid]);

        $bids->load('postScoringResult', 'commission');

        /** @var Bid $currentBid */
        $currentBid = $bids->first(fn(Bid $bidItem) => $bidItem->id === $bid->id);

        $result['extended'] = $bid->extended;
        $result['user'] = $bid->user;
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
