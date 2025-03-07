<?php

namespace App\Modules\Crm\Modules\Company\Http\Resources;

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
            'first_name' => $this->director->person->first_name ?? null,
            'last_name' => $this->director->person->last_name ?? null,
            'middle_name' => $this->director->person->middle_name ?? null,
            'position' => $this->director->position ?? null,
            'power_document' => $this->director->power_document ?? null,
        ];
    }
}
