<?php

namespace App\Modules\Crm\Modules\Company\Http\Resources;

use App\Modules\Crm\Models\CrmCompany;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyFullResource extends JsonResource
{
    public function __construct(
        private readonly CrmCompany $company,
    )
    {
        parent::__construct($company);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->company->id,
            'inn' => $this->company->inn,
            'ogrn' => $this->company->ogrn,
            'creatorUser' => new CompanyUserResource($this->company->creatorUser),
            'responsibleUserId' => $this->company->responsible_user_id,
            'responsibleUser' => new CompanyUserResource($this->company->responsibleUser),
            'sourceType' => $this->company->source_type,
            'sourceChannel' => $this->company->source_channel,
            'sourceAgentId' => $this->company->source_agent_id,
            'sourceAgentContactId' => $this->company->source_agent_contact_id,
            'entity' => new EntityFullResource($this->company->entity),
            'taskCount' => $this->company->activeTasks()->count() + $this->company->dealActiveTasks()->count()
        ];
    }
}
