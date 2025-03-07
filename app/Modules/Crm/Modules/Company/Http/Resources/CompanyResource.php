<?php

namespace App\Modules\Crm\Modules\Company\Http\Resources;

use App\Modules\Crm\Models\CrmCompany;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyResource extends JsonResource
{
    public function __construct(
        private readonly CrmCompany $company,
    )
    {
        parent::__construct($this->company);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->company->id,
            'createdAt' => $this->company->created_at,
            'entity' => new EntityResource($this->company->entity),
        ];
    }
}
