<?php

namespace App\Modules\Crm\Modules\Deal\Service;

use App\Modules\Crm\Enums\ActiveClientState;
use App\Modules\Crm\Models\CrmBoard;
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
        $state = empty($dto->state) ? ActiveClientState::NEW_BID->value : $dto->state;
        $boardId = empty($dto->board->id) ? CrmBoard::getDefault()->id : $dto->board->id;
        if ($state === $deal->state) {
            return $deal;
        }
        // Клиенты в активной работе / Оплачено
        if ($state === ActiveClientState::PAID->value && empty($deal->paid_for)) {
            $deal->paid_for = Carbon::now();
        }
        $deal->state = $state;
        $deal->board_id = $boardId;
        return $deal;
    }
}
