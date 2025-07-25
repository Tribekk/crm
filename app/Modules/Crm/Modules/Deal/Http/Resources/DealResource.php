<?php

namespace App\Modules\Crm\Modules\Deal\Http\Resources;

use App\Models\User;
use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Models\CrmDeal;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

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
        /** @var User $user */
        $user = Auth::user();
        return [
            'id' => $this->deal->id,
            'createdAt' => $this->deal->created_at,
            'title' => $this->deal->title,
            'execSum' => round($this->deal->exec_sum, 2),
            'creditSum' => round($this->deal->credit_sum, 2),
            'sum' => round($this->deal->exec_sum + $this->deal->credit_sum, 2),
            'clientType' => $this->deal->client_type,
            'productTypeTitle' => $this->deal->product_type ? $this->deal->product_type->getTitle() : '',
            'productPurpose' => $this->deal->product_purpose,
            'sourceTypeTitle' => $this->deal->source_type ? $this->deal->source_type->getTitle() : '',
            'sourceChannelTitle' => $this->deal->source_channel ? $this->deal->source_channel->getTitle() : '',
            'state' => $this->deal->state,
            'board' => new BoardResource($this->deal->board),
            'responsibleUser' => new DealUserResource($this->deal->responsibleUser),
            'hasTasks' => $this->deal->activeTasks->isNotEmpty(),
            'rate' => round($this->deal->commission->rate ?? 0, 2),
            'commission' => round($this->deal->commission->commission ?? 0, 2),
            'budgetCompany' => round($this->deal->commission->budget_company ?? 0, 2),
            'preliminaryBudget' => round($this->deal->preliminary_budget ?? 0, 2),
            'company' => new CompanyFullResource($this->deal->company ?? new CrmCompany()),
            'manager' => new DealUserResource($this->deal->manager ?? new User()),
            'managerDepartment' => $this->deal->manager->department->title ?? '',
            'phones' => $this->deal->getAllowedContacts($user)->merge(
                $this->deal->company
                    ? $this->deal->company->entity->getAllowedContacts($user)
                    : new Collection()
            )->pluck('phone'),
            'agents' => DealAgentResource::collection($this->deal->dealAgents),
        ];
    }
}
