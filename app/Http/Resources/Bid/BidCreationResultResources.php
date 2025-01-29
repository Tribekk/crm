<?php

declare(strict_types=1);

namespace App\Http\Resources\Bid;

use App\Models\Bid;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class BidCreationResultResources
 *
 * Информация о заявке
 *
 * @mixin \App\Models\Bids\Bid
 *
 * @package App\Http\Resources\API
 * @author  yzen.dev
 */
class BidCreationResultResources extends JsonResource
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

        return [
            'id' => $bid->id,
            'numberRequest' => $bid->number_request,
            'createdAt' => $bid->created_at,
            'status' => $bid->status,
            'contractType' => $bid->contract_type,
            'bgType' => $bid->bg_type,
            'execSum' => $bid->exec_sum,
            'bankSlug' => $bid->bank_slug,
            'isMultibid' => $bid->isMultiBid(),
            'bgDays' => $bid->bg_days,
            'purchase' => $bid->extended->purchase,
            'entity' => [
                'inn' => $bid->principal->inn,
                'shortName' => $bid->principal->short_name,
            ],
        ];
    }

}
