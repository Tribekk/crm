<?php

namespace App\Modules\Tasks\Http\Resources;

use App\Modules\Crm\Models\CrmDeal;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskTargetDealResource extends JsonResource
{
    public function __construct(
        private readonly CrmDeal $deal,
    )
    {
        parent::__construct($this->deal);
    }

    public function toArray(Request $request): array
    {
        return [
            'type' => 'deal',
            'id' => $this->deal->id,
            'title' => $this->deal->title,
            'company' => $this->deal->company ? new TaskTargetCompanyResource($this->deal->company) : null
        ];
    }
}
