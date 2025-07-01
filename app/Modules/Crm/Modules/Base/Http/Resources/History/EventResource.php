<?php

namespace App\Modules\Crm\Modules\Base\Http\Resources\History;

use App\Modules\Crm\Models\CrmEvent;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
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
            'id' => $this->crmEvent->id,
            'event' => $this->crmEvent->event,
            'eventTitle' => $this->crmEvent->event->getTitle(),
            'content' => new EventContentResource($this->crmEvent->content),
            'createdAt' => $this->crmEvent->created_at,
            'user' => [
                'id' => $this->crmEvent->user->id,
                'fio' => $this->crmEvent->user->getShortFio(),
            ],
        ];
    }
}
