<?php

namespace App\Modules\Crm\Modules\Deal\Events;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;

class CompanyCreated extends AbstractEvent
{
    use Queueable, SerializesModels;

    public function getSlug(): string
    {
        return 'company-created';
    }
}
