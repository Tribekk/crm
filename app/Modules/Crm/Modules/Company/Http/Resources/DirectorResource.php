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
            'firstName' => $this->director->person->first_name ?? null,
            'lastName' => $this->director->person->last_name ?? null,
            'middleName' => $this->director->person->middle_name ?? null,
            'position' => $this->director->position ?? null,
            'powerDocument' => $this->director->power_document ?? null,
        ];
    }
}
