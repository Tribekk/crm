<?php

namespace App\Crm\Modules\Deal\Http\Resources;

use App\Crm\Models\CrmEntity;
use App\Models\Entity\Person;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EntityFullResource extends JsonResource
{
    public function __construct(
        private readonly CrmEntity $entity
    )
    {
        parent::__construct($entity);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->entity->id,
            'fullName' => $this->entity->full_name,
            'inn' => $this->entity->inn,
            'kpp' => $this->entity->kpp,
            'ogrn' => $this->entity->ogrn,
            'contactPhone' => $this->entity->contact_phone,
            'contactEmail' => $this->entity->contact_email,
            'contactSite' => $this->entity->contact_site,
            'bank_bik' => $this->entity->bank_bik,
            'bank_account_number' => $this->entity->bank_account_number,
            'bank_name' => $this->entity->bank_name,
            'bank_correspondent_account' => $this->entity->bank_correspondent_account,
            'contacts' => ContactResource::collection($this->entity->contacts),
            'director' => DirectorResource::make($this->entity->director ?? new Person()),
        ];
    }
}
