<?php

namespace App\Modules\Crm\Modules\Deal\Http\Resources;

use App\Models\Department;
use App\Models\User;
use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Models\CrmDeal;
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
            'preliminaryBudget' => round($this->deal->preliminary_budget, 2),
            'plannedDate' => $this->deal->planned_date,
            'execSum' => round($this->deal->exec_sum, 2),
            'creditSum' => round($this->deal->credit_sum, 2),
            'clientType' => $this->deal->client_type,
            'productType' => $this->deal->product_type,
            'productPurpose' => $this->deal->product_purpose,
            'sourceType' => $this->deal->source_type,
            'sourceChannel' => $this->deal->source_channel,
            'manager' => new DealUserResource($this->deal->manager ?? new User()),
            'department' => new DepartmentResource($this->deal->department ?? new Department()),
            'hasBeenInAnalytics' => $this->deal->has_been_in_analytics,
            'refusalReason' => $this->deal->refusal_reason,
            'state' => $this->deal->state,
            'company' => new CompanyResource($this->deal->company ?? new CrmCompany()),
            'board' => new BoardResource($this->deal->board),
            'responsibleUser' => new DealUserResource($this->deal->responsibleUser),
            'tasks' => DealTaskResource::collection($this->deal->tasks),
            'rate' => round($this->deal->commission->rate, 2),
            'commission' => round($this->deal->commission->commission, 2),
            'budgetCompany' => round($this->deal->commission->budget_company, 2),
        ];
    }
}
