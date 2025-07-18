<?php

namespace App\Http\Resources\CompanySearch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CrmCompanyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        if (empty($this->resource['company'] ?? null)) {
            return [];
        }
        $company = $this->resource['company'];
        return [
            'address' => $company->address,
            'brokerId' => $company->id,
            'director' => $this->director($this->resource['director']),
            'founders' => $this->founders($this->resource['founders']),
            'fullName' => $company->full_name,
            'shortName' => $company->short_name,
            'inn' => $company->inn,
            'kpp' => $company->kpp,
            'ogrn' => $company->ogrn,
            'registrationDate' => $company->date_reg,
        ];
    }

    private function director($resource): array
    {
        if (empty($resource)) {
            return [];
        }
        return [
            'firstName' => $resource->person->first_name ?? null,
            'lastName' => $resource->person->last_name ?? null,
            'middleName' => $resource->person->middle_name ?? null,
            'position' => $resource->position ?? null,
            'powerDocument' => 'Устав'
        ];
    }

    private function founders($resources): array
    {
        if (empty($resources)) {
            return [];
        }
        $founders = [];
        foreach ($resources as $resource) {
            $founders[] = [
                'documentCode' => null,
                'documentDate' => null,
                'documentIssued' => null,
                'documentNumber' => null,
                'documentSeries' => null,
                'documentType' => null,
                'birthDate' => null,
                'fio' => $resource->person->fio ?? null,
                'firstName' => $resource->person->first_name ?? null,
                'inn' => $resource->person->inn ?? null,
                'lastName' => $resource->person->last_name ?? null,
                'middleName' => $resource->person->middle_name ?? null,
                'share' => $resource->share_percent ?? 0.0,
            ];
        }
        return $founders;
    }
}
