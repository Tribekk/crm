<?php

namespace App\Http\Resources\Entity\Founder;

use App\Models\Person;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FounderPersonResource extends JsonResource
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
            'inn' => $this->person->inn,
            'lastName' => $this->person->last_name,
            'firstName' => $this->person->first_name,
            'middleName' => $this->person->middle_name,
            'documentType' => $this->person->document_type,
            'documentSeries' => $this->person->document_series,
            'documentNumber' => $this->person->document_number,
            'documentDate' => $this->person->document_date,
            'documentCode' => $this->person->document_code,
            'documentIssued' => $this->person->document_issued,
            'birthDate' => $this->person->birth_date,
        ];
    }
}
