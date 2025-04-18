<?php

namespace App\Http\Resources\Contact;

use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Modules\Deal\Http\Resources\BoardResource;
use App\Modules\Crm\Modules\Deal\Http\Resources\DealUserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContactDealsResource extends JsonResource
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
            'execSum' => round($this->deal->exec_sum, 2),
            'creditSum' => round($this->deal->credit_sum, 2),
            'sum' => round($this->deal->exec_sum + $this->deal->credit_sum, 2),
            'clientType' => $this->deal->client_type,
            'productType' => $this->deal->product_type,
            'productPurpose' => $this->deal->product_purpose,
            'sourceType' => $this->deal->source_type,
            'sourceChannel' => $this->deal->source_channel,
            'state' => $this->deal->state,
            'stateColor' => $this->deal->getStateColor(),
            'stateTitle' => $this->deal->getStateTitle(),
            'board' => new BoardResource($this->deal->board),
            'responsibleUser' => new DealUserResource($this->deal->responsibleUser),
            'hasTasks' => $this->deal->activeTasks->isNotEmpty(),
            'rate' => round($this->deal->commission->rate, 2),
            'commission' => round($this->deal->commission->commission, 2),
            'budgetCompany' => round($this->deal->commission->budget_company, 2),
        ];
    }
}
