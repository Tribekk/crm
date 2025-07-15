<?php

namespace App\Modules\Crm\Modules\Deal\Http\Resources;

use App\Models\Entity\EntityDirector;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DirectorResource extends JsonResource
{
    public function __construct(
        private readonly EntityDirector $director
    )
    {
        parent::__construct($director);
    }

    public function toArray(Request $request): array
    {
        return [
            'position' => $this->director->position ?? null,
            'powerDocument' => $this->director->power_document ?? null,
            'type' => $this->director->type(),
            'person' => $this->director->isPerson() ? new DirectorPersonResource($this->director->person()) : null,
            'company' => $this->director->isCompany() ? new DirectorCompanyResource($this->director->company()) : null,
        ];
    }
}
