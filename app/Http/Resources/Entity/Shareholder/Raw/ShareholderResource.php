<?php

namespace App\Http\Resources\Entity\Shareholder\Raw;

use App\Models\Entity\Entity;
use App\Models\Entity\Person;
use App\Models\Entity\Shareholder;
use Illuminate\Http\Resources\Json\JsonResource;

class ShareholderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        /** @var Shareholder $shareholder */
        $shareholder = $this->resource;

        /** @var Person|Entity $unit */
        $unit = $shareholder->unit;

        return [
            'id' => $shareholder->id,
            'full_name' => $unit->full_name,
            'inn' => $unit->inn,
            'kpp' => $unit->kpp,
            'ogrn' => $unit->ogrn,
            'birth_date' => $unit->birth_date,
            'birth_place' => $unit->birth_place->strKLADRFormat ?? $unit->birth_place->str ?? $unit->birth_place->strOrigin ?? null,
            'document_series' => $unit->document_series,
            'document_number' => $unit->document_number,
            'document_issued' => $unit->document_issued,
            'document_code' => $unit->document_code,
            'document_date' => $unit->document_date,
            'share' => $shareholder->share->toArray(),
            'is_resident' => $shareholder->is_resident,
            'address' => $unit->address,
            'real_address' => $unit->real_address,
            'contact_phone' => $unit->contact_phone,
            'contact_email' => $unit->contact_email,
            'citizenship' => $unit->citizenship,
            //'gender' => $unit->gender ?? null,
            'gender' => null,
            'is_real_address_equals_address' => $unit->is_real_address_equals_address,
        ];
    }
}
