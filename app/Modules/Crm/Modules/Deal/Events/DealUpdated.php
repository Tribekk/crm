<?php

namespace App\Modules\Crm\Modules\Deal\Events;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;

class DealUpdated extends AbstractEvent
{
    use Queueable, SerializesModels;

    public function getSlug(): string
    {
        return 'deal-updated';
    }
}
