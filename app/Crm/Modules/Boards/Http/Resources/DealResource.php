<?php

namespace App\Crm\Modules\Boards\Http\Resources;

use App\Crm\Models\CrmCompany;
use App\Crm\Models\CrmDeal;
use App\Crm\Modules\Deal\Http\Resources\CompanyResource;
use App\Crm\Modules\Deal\Http\Resources\DealTaskResource;
use App\Crm\Modules\Deal\Http\Resources\DealUserResource;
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
            'createdAt' => $this->deal->created_at,
            'title' => $this->deal->title,
            'execSum' => $this->deal->exec_sum,
            'state' => $this->deal->state,
            'company' => new CompanyResource($this->deal->company ?? new CrmCompany()),
            'responsibleUser' => new DealUserResource($this->deal->responsibleUser),
            'tasks' => DealTaskResource::collection($this->deal->tasks),
        ];
    }
}
