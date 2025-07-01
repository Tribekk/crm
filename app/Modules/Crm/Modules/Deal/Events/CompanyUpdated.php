<?php

namespace App\Modules\Crm\Modules\Deal\Events;

use App\Enums\CrmEventEnum;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;

class CompanyUpdated extends AbstractEvent
{
    use Queueable, SerializesModels;

    public function getSlug(): string
    {
        return CrmEventEnum::COMPANY_UPDATED->value;
    }
}
