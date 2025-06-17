<?php

namespace App\Modules\External\Service;

use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\SaveDealDto;
use App\Modules\Crm\Modules\Deal\Service\DealService;

readonly class ExternalDealService
{
    public function __construct(private DealService $service)
    {
    }

    /**
     * @param SaveDealDto $dto
     * @param string|null $comment
     *
     * @return string
     * @throws \Exception
     */
    public function createByWPForm(SaveDealDto $dto, string|null $comment): string
    {
        $deal = $this->service->create($dto);
        $deal->comments()->create(['message' => $comment, 'user_id' => $dto->currentUser->id]);
        return $deal->id;
    }
}
