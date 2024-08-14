<?php

namespace App\Crm\Modules\Deal\Http\Resources;

use App\Crm\Models\CrmDeal;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DealResource extends JsonResource
{
    public function __construct(
        private readonly CrmDeal $deal,
    )
    {
        parent::__construct($deal);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->deal->id,
            'title' => $this->deal->title,
            'sum' => $this->deal->sum,
            'state' => $this->deal->state,

            'company' => new CompanyResource($this->deal->company),
            'board' => new BoardResource($this->deal->board),
            'responsibleUser' => new ResponsibleUserResource($this->deal->responsibleUser),
        ];
    }
}
