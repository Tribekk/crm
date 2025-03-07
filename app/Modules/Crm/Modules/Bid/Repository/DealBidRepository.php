<?php

namespace App\Modules\Crm\Modules\Bid\Repository;

use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmDealBid;
use App\Modules\Crm\Modules\Base\Repository\AbstractRepository;
use App\Modules\Crm\Modules\Bid\Dto\DealBidDto;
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
