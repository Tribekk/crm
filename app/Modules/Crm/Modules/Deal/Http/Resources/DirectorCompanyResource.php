<?php

namespace App\Modules\Crm\Modules\Deal\Http\Resources;

use App\Models\Entity\Entity;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DirectorCompanyResource extends JsonResource
{
    public function __construct(
        private readonly Entity $company
    )
    {
        parent::__construct($company);
    }

    public function toArray(Request $request): array
    {
        return [
            'inn' => $this->company->inn,
            'fullName' => $this->company->full_name,
            'shortName' => $this->company->short_name,
        ];
    }
}
