<?php

namespace App\Modules\Crm\Modules\Deal\Http\Resources;

use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Models\CrmEntity;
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
            'entity' => new EntityFullResource($this->company->entity ?? new CrmEntity()),
        ];
    }
}
