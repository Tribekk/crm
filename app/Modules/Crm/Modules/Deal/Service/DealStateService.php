<?php

namespace App\Modules\Crm\Modules\Deal\Service;

use App\Modules\Crm\Enums\ActiveClientState;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\SaveDealDto;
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
