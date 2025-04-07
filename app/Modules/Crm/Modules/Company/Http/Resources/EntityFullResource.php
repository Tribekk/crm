<?php

namespace App\Modules\Crm\Modules\Company\Http\Resources;

use App\Models\Entity\EntityDirector;
use App\Models\User;
use App\Modules\Crm\Models\CrmEntity;
use App\Modules\Crm\Modules\Deal\Http\Resources\FounderResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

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
        /** @var User $user */
        $user = Auth::user();
        return [
            'id' => $this->entity->id,
            'brokerId' => $this->entity->broker_id,
            'fullName' => $this->entity->full_name,
            'shortName' => $this->entity->short_name,
            'inn' => $this->entity->inn,
            'ogrn' => $this->entity->ogrn,
            'address' => $this->entity->address,
            'registrationDate' => $this->entity->registration_date,
            'contactPhone' => $this->entity->contact_phone,
            'contactEmail' => $this->entity->contact_email,
            'contactSite' => $this->entity->contact_site,
            'bankBik' => $this->entity->bank_bik,
            'bankName' => $this->entity->bank_name,
            'bankCorrespondentAccount' => $this->entity->bank_correspondent_account,
            'bankAccountNumber' => $this->entity->bank_account_number,
            'contacts' => ContactResource::collection($this->entity->getAllowedContacts($user)),
            'director' => DirectorResource::make($this->entity->director ?? new EntityDirector()),
            'founders' => FounderResource::collection($this->entity->actualFounders),
        ];
    }
}
