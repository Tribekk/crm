<?php

namespace App\Modules\Crm\Modules\Bid\Repository;

use App\Modules\Crm\Models\CrmDealBidStatus;
use App\Modules\Crm\Modules\Base\Repository\AbstractRepository;
use App\Modules\Crm\Modules\Bid\Dto\DealBidStatusDto;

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
