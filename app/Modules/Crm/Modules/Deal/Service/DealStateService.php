<?php

namespace App\Modules\Crm\Modules\Deal\Service;

use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmState;
use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\SaveDealDto;
use Carbon\Carbon;

class DealStateService
{
    public function __construct()
    {
    }

    public static function stateUpdate(CrmDeal $deal, SaveDealDto $dto): CrmDeal
    {
        if ($deal->state_id === $dto->state->id) {
            if (is_null($dto->state->id)) {
                $state = CrmState::getDefault();
                $deal->state_id = $state->id;
                $deal->board_id = $state->board_id;
                return $deal;
            }
            return $deal;
        }
        /** @var CrmState|null $state */
        $state = CrmState::find($dto->state->id);
        if (!$state) {
            return $deal;
        }
        // Клиенты в активной работе / Оплачено
        if ($state->name === 'PAID' && empty($deal->paid_for)) {
            $deal->paid_for = Carbon::now();
        }
        $deal->state_id = $state->id;
        $deal->board_id = $state->board_id;
        return $deal;
    }
}
