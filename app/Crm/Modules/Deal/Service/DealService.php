<?php

namespace App\Crm\Modules\Deal\Service;

use App\Crm\Models\CrmDeal;
use App\Crm\Modules\Deal\Dto\ChangeStateDto;
use App\Crm\Modules\Deal\Dto\CreateDealDto;
use App\Crm\Modules\Deal\Repository\DealRepository;

class DealService
{
    public function __construct(
        private readonly DealRepository $dealRepository,
    )
    {
    }

    public function create(CreateDealDto $dto): CrmDeal
    {
        # TODO: логирование
        return $this->dealRepository->create($dto);
    }

    public function changeState(CrmDeal $deal, ChangeStateDto $dto): void
    {
        # TODO: логирование
        $this->dealRepository->changeState($dto);
    }
}
