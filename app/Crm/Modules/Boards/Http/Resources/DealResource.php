<?php

namespace App\Crm\Modules\Boards\Http\Resources;

use App\Crm\Models\CrmDeal;
use App\Crm\Modules\Deal\Http\Resources\CompanyResource;
use App\Crm\Modules\Deal\Http\Resources\responsibleUserResource;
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
            'execSum' => $this->deal->exec_sum,
            'state' => $this->deal->state,

            'company' => new CompanyResource($this->deal->company),
            'responsibleUser' => new ResponsibleUserResource($this->deal->responsibleUser),
        ];
    }
}
