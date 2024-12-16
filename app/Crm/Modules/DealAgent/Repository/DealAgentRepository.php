<?php

namespace App\Crm\Modules\DealAgent\Repository;

use App\Crm\Models\CrmDeal;
use App\Crm\Models\CrmDealAgent;
use App\Crm\Models\CrmDealBid;
use App\Crm\Modules\Base\Repository\AbstractRepository;
use App\Crm\Modules\Bid\Dto\DealBidDto;
use Illuminate\Support\Collection;

class DealAgentRepository extends AbstractRepository
{
    public function getModelClass(): string
    {
        return CrmDealAgent::class;
    }

    public function getByDeal(CrmDeal $deal): Collection
    {
        return CrmDealAgent::where('deal_id', $deal->id)->get();
    }
}
