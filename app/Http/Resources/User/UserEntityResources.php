<?php

declare(strict_types=1);

namespace App\Http\Resources\User;

use App\Enums\UserTypeEnum;
use App\Models\Entity\Entity;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class UserEntityResources
 *
 * @package App\Http\Resources\User
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class UserEntityResources extends JsonResource
{
    public function __construct(
        private readonly Entity $entity
    )
    {
        parent::__construct($entity);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->entity->id,
            'title' => $this->entity->title,
            'inn' => $this->entity->inn,
            'kpp' => $this->entity->kpp,
            'ogrn' => $this->entity->ogrn,
            'fullName' => $this->entity->full_name ?? null,
            'shortName' => $this->entity->short_name ?? null,
            'address' => $this->entity->address ?? null,
            'contactEmail' => $this->entity->contact_email ?? null,
            'contactPhone' => $this->entity->contact_phone ?? null,
            'bankName' => $this->entity->bank_name ?? null,
            'bankBik' => $this->entity->bank_bik ?? null,
            'bankAccountNumber' => $this->entity->bank_account_number ?? null,
            'bankCorrespondentAccount' => $this->entity->bank_correspondent_account ?? null,
            'directorFirstName' => $this->entity->director->person->first_name ?? null,
            'directorLastName' => $this->entity->director->person->last_name ?? null,
            'directorMiddleName' => $this->entity->director->person->middle_name ?? null,
            'directorInn' => $this->entity->director->person->inn ?? null,
            'directorPosition' => $this->entity->director->position ?? null,
            'directorPowerDocument' => $this->entity->director->power_document ?? null,
        ];
    }
}
