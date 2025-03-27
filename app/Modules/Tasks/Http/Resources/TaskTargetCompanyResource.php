<?php

namespace App\Modules\Tasks\Http\Resources;

use App\Modules\Crm\Models\CrmCompany;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskTargetCompanyResource extends JsonResource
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
            'type' => 'company',
            'id' => $this->company->id,
            'inn' => $this->company->inn,
            'ogrn' => $this->company->ogrn,
            'title' => $this->company->entity->short_name ?? $this->company->entity->full_name,
        ];
    }
}
