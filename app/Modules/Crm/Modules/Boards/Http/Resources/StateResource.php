<?php

namespace App\Modules\Crm\Modules\Boards\Http\Resources;

use App\Modules\Crm\Enums\DealState;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StateResource extends JsonResource
{
    public function __construct(
        private readonly DealState $state,
    )
    {
        parent::__construct($state);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->state,
            'title' => $this->state->getTitle(),
            'color' => $this->state->getColor(),
        ];
    }
}
