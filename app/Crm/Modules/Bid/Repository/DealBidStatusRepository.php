<?php

namespace App\Crm\Modules\Bid\Repository;

use App\Crm\Models\CrmDealBidStatus;
use App\Crm\Modules\Base\Repository\AbstractRepository;
use App\Crm\Modules\Bid\Dto\DealBidStatusDto;

class DealBidStatusRepository extends AbstractRepository
{
    public function getModelClass(): string
    {
        return CrmDealBidStatus::class;
    }

    public function create(DealBidStatusDto $dto): CrmDealBidStatus
    {
        return CrmDealBidStatus::create($dto->toArray());
    }
}
