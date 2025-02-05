<?php

namespace App\Crm\Modules\Deal\Http\Resources;

use App\Crm\Models\CrmCompany;
use App\Crm\Models\CrmEntity;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyResource extends JsonResource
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
            'entity' => new EntityResource($this->company->entity ?? new CrmEntity()),
        ];
    }
}
