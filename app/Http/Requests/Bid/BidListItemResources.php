<?php

declare(strict_types=1);

namespace App\Http\Requests\Bid;

use App\Enums\BankSlugEnum;
use App\Enums\BidStatusEnum;
use App\Enums\BidTagsEnum;
use App\Enums\UserTypeEnum;
use App\Service\Bid\Commission\CommissionHelper;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

/**
 * Class BidsListItemResources
 *
 * Сокращенная информация о заявке (для списка)
 *
 * @mixin \App\Models\Bid
 * @mixin \App\Models\ExtendedBid
 * @mixin \App\Models\Commission
 *
 * @package App\Http\Resources\API
 * @author yzen.dev
 */
class BidListItemResources extends JsonResource
{
    /**
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {

        return [
            'id' => $this->id,
            'number' => $this->number_request,
            'status' => $this->status,
            'bgType' => $this->bg_type,
            'contractType' => $this->contract_type,
            'biddingLaw' => $this->bidding_law,
            'bgDays' => $this->bg_days,
            'execSum' => $this->exec_sum,
            'bankSlug' => $this->bank_slug,
            'createdAt' => $this->created_at,
            'updatedAt' => $this->updated_at,
            'releaseDate' => $this->release_date,
            'purchase' => $this->purchase,
            'biddingDate' => $this->bidding_date,
            'favorite' => $this->favorite,
            'manager_id' => $this->manager_id,
            'managerFio' => $this->managerFio ?? null,
            'user_id' => $this->user_id,
            'userFio' => $this->userFio ?? null,
            'principal' =>
                [
                    'id' => $this->principal_id,
                    'inn' => $this->principal_inn,
                    'shortName' => $this->principal_short_name,
                    'contactPhone' => $this->principal_contact_phone,
                    'contactSite' => $this->principal_contact_site,
                    'contactEmail' => $this->principal_contact_email,
                ],
            'tags' => $this->tags,
        ];

    }

}
