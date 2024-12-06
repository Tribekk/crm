<?php

namespace App\Crm\Modules\Deal\Service;

use App\Crm\Enums\ActiveClientState;
use App\Crm\Models\CrmDeal;
use App\Crm\Modules\Deal\Dto\SaveDeal\SaveDealDto;
use Carbon\Carbon;

class DealStateService
{
    public function __construct()
    {
    }

    public static function stateUpdate(CrmDeal $deal, SaveDealDto $dto): CrmDeal
    {
        if ($dto->state === $deal->state) {
            return $deal;
        }
        // Клиенты в активной работе / Оплачено
        if ($dto->state === ActiveClientState::PAID->value && empty($deal->paid_for)) {
            $deal->paid_for = Carbon::now();
        }
        $deal->state = $dto->state;
        return $deal;
    }
}
