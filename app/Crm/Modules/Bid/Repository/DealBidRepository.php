<?php

namespace App\Crm\Modules\Bid\Repository;

use App\Crm\Models\CrmDeal;
use App\Crm\Models\CrmDealBid;
use App\Crm\Modules\Base\Repository\AbstractRepository;
use App\Crm\Modules\Bid\Dto\DealBidDto;
use Illuminate\Support\Collection;

class DealBidRepository extends AbstractRepository
{
    public function getModelClass(): string
    {
        return CrmDealBid::class;
    }

    public function getByDeal(CrmDeal $deal): Collection
    {
        return CrmDealBid::where('crm_deal_id', $deal->id)->with('statuses')->get();
    }

    public function getById(int $bidId): CrmDealBid|null
    {
        return CrmDealBid::where('bid_id', $bidId)->first();
    }

    public function create(DealBidDto $dto): CrmDealBid
    {
        return CrmDealBid::create($dto->toArray());
    }
}
