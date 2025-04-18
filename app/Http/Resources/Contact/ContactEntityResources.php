<?php

declare(strict_types=1);

namespace App\Http\Resources\Contact;

use App\Models\Entity\Entity;
use App\Modules\Crm\Models\CrmEntity;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class ContactEntityResources
 *
 * @package App\Http\Resources\Contact
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class ContactEntityResources extends JsonResource
{
    public function __construct(
        private readonly CrmEntity $entity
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
            'short_name' => $this->entity->short_name,
            'inn' => $this->entity->inn,
            'ogrn' => $this->entity->ogrn,
            'kpp' => $this->entity->kpp,
            'contact_email' => $this->entity->contact_email,
            'contact_phone' => $this->entity->contact_phone,
            'contact_site' => $this->entity->contact_site,
            'address' => $this->entity->address,
            'bank_bik' => $this->entity->bank_bik,
            'bank_name' => $this->entity->bank_name,
            'bank_correspondent_account' => $this->entity->bank_correspondent_account,
            'bank_account_number' => $this->entity->bank_account_number,
        ];
    }

}
