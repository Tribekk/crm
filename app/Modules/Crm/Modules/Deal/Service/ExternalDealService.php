<?php

namespace App\Modules\Crm\Modules\Deal\Service;

use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\SaveDealDto;

readonly class ExternalDealService
{
    public function __construct(private DealService $service)
    {
    }

    /**
     * @param SaveDealDto $dto
     * @param string|null $comment
     *
     * @return void
     * @throws \Exception
     */
    public function createByWPForm(SaveDealDto $dto, string|null $comment): void
    {
        $deal = $this->service->create($dto);
        $deal->comments()->create(['message' => $comment, 'user_id' => $dto->currentUser->id]);
    }
}
