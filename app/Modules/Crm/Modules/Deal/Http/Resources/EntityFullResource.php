<?php

namespace App\Modules\Crm\Modules\Deal\Http\Resources;

use App\Http\Resources\Entity\Director\DirectorResource;
use App\Http\Resources\Entity\Founder\FounderResource;
use App\Models\Entity\EntityDirector;
use App\Models\User;
use App\Modules\Crm\Models\CrmEntity;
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
            'address' => $this->entity->address,
            'addressData' => $this->entity->addressData,
            'registrationDate' => $this->entity->registration_date,
            'inn' => $this->entity->inn,
            'kpp' => $this->entity->kpp,
            'ogrn' => $this->entity->ogrn,
            'contactPhone' => $this->entity->contact_phone,
            'contactEmail' => $this->entity->contact_email,
            'bankBik' => $this->entity->bank_bik,
            'bankAccountNumber' => $this->entity->bank_account_number,
            'bankName' => $this->entity->bank_name,
            'bankCorrespondentAccount' => $this->entity->bank_correspondent_account,
            'contacts' => ContactResource::collection($this->entity->getAllowedContacts($user)),
            'director' => DirectorResource::make($this->entity->director ?? new EntityDirector()),
            'founders' => FounderResource::collection($this->entity->actualFounders),
        ];
    }
}
