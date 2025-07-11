<?php

declare(strict_types=1);

namespace App\Http\Resources\Agent;

use App\Models\Entity\Entity;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class AgentCollectionResources
 *
 * @package App\Http\Resources\Agent
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class AgentEntityResources extends JsonResource
{
    public function __construct(
        private readonly Entity $entity
    )
    {
        parent::__construct($entity);
    }

    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->entity->id,
            'shortName' => $this->entity->short_name,
            'inn' => $this->entity->inn,
            'ogrn' => $this->entity->ogrn,
            'kpp' => $this->entity->kpp,
            'contactEmail' => $this->entity->contact_email,
            'contactPhone' => $this->entity->contact_phone,
            'contactSite' => $this->entity->contact_site,
            'address' => $this->entity->address,
            'bankBik' => $this->entity->bank_bik,
            'bankName' => $this->entity->bank_name,
            'bankCorrespondentAccount' => $this->entity->bank_correspondent_account,
            'bankAccountNumber' => $this->entity->bank_account_number,
        ];
    }

}
