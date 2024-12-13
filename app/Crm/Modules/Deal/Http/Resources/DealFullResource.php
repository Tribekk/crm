<?php

namespace App\Crm\Modules\Deal\Http\Resources;

use App\Crm\Models\CrmDeal;
use App\Models\Department;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Opekunov\Centrifugo\Centrifugo;

class DealFullResource extends JsonResource
{
    public function __construct(
        private readonly CrmDeal $deal,
    )
    {
        parent::__construct($deal);
    }

    public function toArray(Request $request): array
    {
        $token = $this->token($this->deal->id);
        return [
            'id' => $this->deal->id,
            'title' => $this->deal->title,
            'execSum' => round($this->deal->exec_sum, 2),
            'creditSum' => round($this->deal->credit_sum, 2),
            'budgetCompany' => round($this->deal->budget_company, 2),
            'budgetAgent' => round($this->deal->budget_agent, 2),
            'clientType' => $this->deal->client_type,
            'productType' => $this->deal->product_type,
            'sourceType' => $this->deal->source_type,
            'sourceChannel' => $this->deal->source_channel,
            'refusalReason' => $this->deal->refusal_reason,
            'state' => $this->deal->state,
            'hasBeenInAnalytics' => $this->deal->has_been_in_analytics,
            'createdAt' => $this->deal->created_at,
            'company' => new CompanyFullResource($this->deal->company),
            'board' => new BoardResource($this->deal->board),
            'responsibleUser' => new DealUserResource($this->deal->responsibleUser),
            'manager' => new DealUserResource($this->deal->manager ?? new User()),
            'department' => new DepartmentResource($this->deal->department ?? new Department()),
            'issuedChannel' => $this->deal->issued_channel,
            'issuedBank' => $this->deal->issued_bank,
            'issuedPortal' => $this->deal->issued_portal,
            'profileType' => $this->deal->profile_type,
            'rate' => round($this->deal->rate, 2),
            'commission' => round($this->deal->commission, 2),
            'income' => round($this->deal->income, 2),
            'companyIncome' => round($this->deal->company_income, 2),
            // Для сокетов
            'tokenPublic' => $token['public'],
            'tokenPrivate' => $token['private'],
        ];
    }

    private function token($dealId)
    {
        $expire = Carbon::now()->addDay();
        $centrifugo = new Centrifugo();
        return [
            'public' => $centrifugo->generateConnectionToken($dealId, $expire),
            'private' => $centrifugo->generateSubscriptionToken($dealId, "yobox:deal-{$dealId}", $expire),
        ];
    }
}
