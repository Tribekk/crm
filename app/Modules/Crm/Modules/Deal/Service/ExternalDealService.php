<?php

namespace App\Modules\Crm\Modules\Deal\Service;

use App\Enums\Sipuni\SipuniEventEnum;
use App\Enums\Sipuni\SipuniHangUpStatusEnum;
use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\SaveDealDto;
use App\Modules\Crm\Modules\Deal\Dto\SipuniEventDto;
use App\Modules\Crm\Modules\Deal\Repository\DealRepository;

readonly class ExternalDealService
{
    public function __construct(private DealService    $service,
                                private DealRepository $dealRepository,)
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

    /**
     * @param SipuniEventDto $dto
     *
     * @return void
     */
    public function sipuniEvent(SipuniEventDto $dto): void
    {
        if ($dto->event !== SipuniEventEnum::HANG_UP) {
            return;
        }
        // Схема: Входящая
        if ($dto->treeNumber !== "000106414") {
            return;
        }
        // Статус: "Вызов отвечен"
        if ($dto->status !== SipuniHangUpStatusEnum::ANSWER) {
            return;
        }
        $deals = $this->dealRepository->getDealsByWPRequest($dto->timestamp, $dto->srcNum);
        // Найти все сделки, созданные после $dto->timestamp, которые имеют источник "Вход",
        // где менеджер - Анастасия, и для которых есть контактные данные $dto->srcNum
    }
}
