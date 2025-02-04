<?php

namespace App\Crm\Modules\Deal\Http\Resources;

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
            'firstName' => $this->director->first_name ?? null,
            'lastName' => $this->director->last_name ?? null,
            'middleName' => $this->director->middle_name ?? null,
            'position' => $this->director->position ?? null,
            'powerDocument' => $this->director->power_document ?? null,
        ];
    }
}
