<?php

namespace App\Crm\Modules\Deal\Http\Resources;

use App\Models\Entity\EntityDirector;
use App\Models\Entity\EntityFounder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FounderResource extends JsonResource
{
    public function __construct(
        private readonly EntityFounder $founder
    )
    {
        parent::__construct($founder);
    }

    public function toArray(Request $request): array
    {
        return [
            'fio' => $this->founder->person->getFullNameAttribute() ?? null,
            'firstName' => $this->founder->person->first_name ?? null,
            'lastName' => $this->founder->person->last_name ?? null,
            'middleName' => $this->founder->person->middle_name ?? null,
            'inn' => $this->founder->person->inn,
            'documentType' => $this->founder->person->document_type,
            'documentSeries' => $this->founder->person->document_series,
            'documentNumber' => $this->founder->person->document_number,
            'documentCode' => $this->founder->person->document_code,
            'documentIssued' => $this->founder->person->document_issued,
            'documentDate' => $this->founder->person->document_date,
            'share' => $this->founder->share ?? 0.0,
        ];
    }
}
