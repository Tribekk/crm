<?php

namespace App\Crm\Modules\Deal\Http\Resources;

use App\Crm\Models\CrmEntity;
use App\Models\Entity\Person;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DirectorResource extends JsonResource
{
    public function __construct(
        private readonly Person $director
    )
    {
        parent::__construct($director);
    }

    public function toArray(Request $request): array
    {
        return [
            'first_name' => $this->director->first_name ?? null,
            'last_name' => $this->director->last_name ?? null,
            'middle_name' => $this->director->middle_name ?? null,
            'position' => $this->director->position ?? null,
            'power_document' => $this->director->power_document ?? null,
        ];
    }
}
