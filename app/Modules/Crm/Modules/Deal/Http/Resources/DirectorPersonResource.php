<?php

namespace App\Modules\Crm\Modules\Deal\Http\Resources;

use App\Models\Person;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DirectorPersonResource extends JsonResource
{
    public function __construct(
        private readonly Person $person
    )
    {
        parent::__construct($person);
    }

    public function toArray(Request $request): array
    {
        return [
            'lastName' => $this->person->last_name,
            'firstName' => $this->person->first_name,
            'middleName' => $this->person->middle_name,
        ];
    }
}
