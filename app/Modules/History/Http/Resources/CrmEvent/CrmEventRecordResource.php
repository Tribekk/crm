<?php

namespace App\Modules\History\Http\Resources\CrmEvent;

use App\Modules\Crm\Models\CrmEvent;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CrmEventRecordResource extends JsonResource
{
    public function __construct(
        private readonly CrmEvent $crmEvent,
    )
    {
        parent::__construct($crmEvent);
    }

    public function toArray(Request $request): array
    {
        return [
            'event' => $this->crmEvent->event,
            'id' => $this->crmEvent->id,
            'eventTitle' => $this->crmEvent->event->getTitle(),
            'content' => new CrmEventContentResource($this->crmEvent->content),
            'createdAt' => $this->crmEvent->created_at,
            'user' => [
                'id' => $this->crmEvent->user->id,
                'fio' => $this->crmEvent->user->getShortFio(),
            ],
        ];
    }
}
