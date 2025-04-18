<?php

declare(strict_types=1);

namespace App\Http\Resources\Contact;

use App\Http\Resources\Agent\AgentCollectionEntityResources;
use App\Models\Agent;
use App\Models\Contact;
use App\Models\Entity\Entity;
use App\Modules\Crm\Models\CrmEntity;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class ContactCollectionResources
 *
 * @package App\Http\Resources\Contact
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class ContactCollectionResources extends JsonResource
{
    public function __construct(
        private readonly Contact $contact
    )
    {
        parent::__construct($contact);
    }

    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray(Request $request): array
    {
        $entity = ($this->contact->contactable instanceof CrmEntity)
            ? $this->contact->contactable
            : null;
        return [
            'id' => $this->contact->id,
            'fio' => $this->contact->fio,
            'phone' => $this->contact->phone,
            'email' => $this->contact->email,
            'entity' => $entity ? new ContactCollectionEntityResources($entity) : null,
        ];
    }

}
