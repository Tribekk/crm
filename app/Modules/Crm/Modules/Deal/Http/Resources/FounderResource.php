<?php

namespace App\Modules\Crm\Modules\Deal\Http\Resources;

use App\Models\Entity\EntityFounder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FounderResource extends JsonResource
{
    public function __construct(
        private readonly EntityFounder $founder
    )
    {
        parent::__construct($founder);
    }

    public function toArray(Request $request): array
    {
        return [
            'share' => $this->founder->share ?? 0.0,
            'type' => $this->founder->type(),
            'person' => $this->founder->isPerson() ? new FounderPersonResource($this->founder->person()) : null,
            'company' => $this->founder->isCompany() ? new FounderCompanyResource($this->founder->company()) : null,
        ];
    }
}
