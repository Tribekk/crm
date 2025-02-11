<?php

namespace App\Crm\Modules\Company\Http\Resources;

use App\Crm\Models\CrmEntity;
use App\Models\Entity\EntityDirector;
use App\Models\Person;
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
            'ogrn' => $this->entity->ogrn,
            'contactPhone' => $this->entity->contact_phone,
            'contactEmail' => $this->entity->contact_email,
            'contactSite' => $this->entity->contact_site,
            'contacts' => ContactResource::collection($this->entity->contacts),
            'director' => DirectorResource::make($this->entity->director ?? new EntityDirector())
        ];
    }
}
