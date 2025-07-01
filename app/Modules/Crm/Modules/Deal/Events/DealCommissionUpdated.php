<?php

namespace App\Modules\Crm\Modules\Deal\Events;

use App\Enums\CrmEventEnum;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;

class DealCommissionUpdated extends AbstractEvent
{
    use Queueable, SerializesModels;

    public function getSlug(): string
    {
        return CrmEventEnum::DEAL_COMMISSION_UPDATED->value;
    }
}
