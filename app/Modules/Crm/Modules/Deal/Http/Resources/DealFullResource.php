<?php

namespace App\Modules\Crm\Modules\Deal\Http\Resources;

use App\Models\Department;
use App\Models\User;
use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmDealCommission;
use App\Modules\Crm\Models\CrmEntity;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;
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
        /** @var User $user */
        $user = Auth::user();
        $token = $this->token($this->deal->id);
        return [
            'id' => $this->deal->id,
            'paidFor' => $this->deal->paid_for ? $this->deal->paid_for->format('Y-m-d') : null,
            'title' => $this->deal->title,
            'execSum' => round($this->deal->exec_sum, 2),
            'plannedDate' => $this->deal->planned_date ? $this->deal->planned_date->format('Y-m-d') : null,
            'preliminaryBudget' => round($this->deal->preliminary_budget, 2),
            'creditSum' => round($this->deal->credit_sum, 2),
            'clientType' => $this->deal->client_type,
            'productType' => $this->deal->product_type,
            'productPurpose' => $this->deal->product_purpose,
            'sourceType' => $this->deal->source_type,
            'sourceChannel' => $this->deal->source_channel,
            'notTargeted' => $this->deal->not_targeted,
            'isReturned' => $this->deal->is_returned,
            'refusalReason' => $this->deal->refusal_reason,
            'state' => $this->deal->state,
            'hasBeenInAnalytics' => $this->deal->has_been_in_analytics,
            'createdAt' => $this->deal->created_at,
            'company' => new CompanyFullResource($this->deal->company ?? new CrmCompany()),
            'board' => new BoardResource($this->deal->board),
            'responsibleUser' => new DealUserResource($this->deal->responsibleUser),
            'manager' => new DealUserResource($this->deal->manager ?? new User()),
            'department' => new DepartmentResource($this->deal->department ?? new Department()),
            'issuedChannel' => $this->deal->issued_channel,
            'issuedBank' => $this->deal->issued_bank,
            'profileType' => $this->deal->profile_type,
            'commission' => new CommissionResource($this->deal->commission ?? new CrmDealCommission()),
            'agents' => DealAgentResource::collection($this->deal->dealAgents),
            'note' => $this->deal->note,
            'organizationId' => $this->deal->organization_id,
            'warrantyEndDate' => $this->deal->warranty_end_date,
            'purchaseNumber' => $this->deal->purchase_number,
            'purchaseLink' => $this->deal->purchase_link,
            'purchaseContractNumber' => $this->deal->purchase_contract_number,
            'beneficiary' => EntityFullResource::make($this->deal->beneficiary ?? new CrmEntity()),
            'procurementObject' => $this->deal->procurement_object,
            'customerType' => $this->deal->customer_type,
            'customer' => EntityFullResource::make($this->deal->customer ?? new CrmEntity()),
            'taskCount' => $this->deal->activeTasks->count(),
            'mailCount' => $this->deal->mails->count(),
            'callCount' => $this->deal->calls->count(),
            'accountingComment' => $this->deal->accounting_comment,
            'accountingPackage' => $this->deal->accounting_package,
            'contacts' => ContactResource::collection($this->deal->getAllowedContacts($user)),
            'isFrameworkAgreement' => $this->deal->is_framework_agreement,
            'frameworkAgreementNumber' => $this->deal->framework_agreement_number,
            'frameworkAgreementDate' => $this->deal->framework_agreement_date ? $this->deal->framework_agreement_date->format('Y-m-d') : null,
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
            'private' => $centrifugo->generateSubscriptionToken($dealId, "fkc:deal-{$dealId}", $expire),
        ];
    }
}
