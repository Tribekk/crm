<?php

namespace App\Modules\Crm\Modules\Deal\Http\Resources;

use App\Models\Entity\Entity;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class EntityResource extends JsonResource
{
    public function __construct(
        private readonly Entity $entity
    )
    {
        parent::__construct($entity);
    }

    public function toArray(Request $request): array
    {
        /** @var User $user */
        $user = Auth::user();
        return [
            'id' => $this->entity->id,
            'fullName' => $this->entity->full_name,
            'inn' => $this->entity->inn,
            'ogrn' => $this->entity->ogrn,
            'contactPhone' => $this->entity->contact_phone,
            'contactEmail' => $this->entity->contact_email,
            'contactSite' => $this->entity->contact_site,
            'contacts' => ContactResource::collection($this->entity->getAllowedContacts($user)),
        ];
    }
}
