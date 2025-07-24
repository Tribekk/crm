<?php

namespace App\Http\Resources\Organization;

use App\Http\Resources\Entity\Director\DirectorResource;
use App\Models\Address;
use App\Models\Entity\EntityDirector;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class OrganizationResource
 *
 * @package App\Http\Resources\Organization
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class OrganizationResource extends JsonResource
{
    public function __construct(
        private readonly Organization $organization
    )
    {
        parent::__construct($organization);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->organization->id,
            'title' => $this->organization->title,
            'inn' => $this->organization->inn,
            'kpp' => $this->organization->entity->kpp,
            'ogrn' => $this->organization->ogrn,
            'vat' => $this->organization->vat,
            'fullName' => $this->organization->entity->full_name ?? null,
            'shortName' => $this->organization->entity->short_name ?? null,
            'address' => $this->organization->entity->address ?? null,
            'addressData' => $this->organization->entity->addressData,
            'contactEmail' => $this->organization->entity->contact_email ?? null,
            'contactPhone' => $this->organization->entity->contact_phone ?? null,
            'bankName' => $this->organization->entity->bank_name ?? null,
            'bankBik' => $this->organization->entity->bank_bik ?? null,
            'bankAccountNumber' => $this->organization->entity->bank_account_number ?? null,
            'bankCorrespondentAccount' => $this->organization->entity->bank_correspondent_account ?? null,
            'director' => DirectorResource::make($this->organization->entity->director ?? new EntityDirector()),
            'accountant' => [
                'firstName' => $this->organization->entity->accountant->person->first_name ?? null,
                'lastName' => $this->organization->entity->accountant->person->last_name ?? null,
                'middleName' => $this->organization->entity->accountant->person->middle_name ?? null,
                'position' => $this->organization->entity->accountant->position ?? null,
            ],
            'profileTypes' => $this->organization->profile_types,
        ];
    }
}
