<?php

declare(strict_types=1);

namespace App\Http\Resources\Contact;

use App\Http\Resources\Entity\EntityFullResource;
use App\Models\Contact;
use App\Modules\Crm\Models\CrmEntity;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class ContactResources
 *
 * @package App\Http\Resources\Contact
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class ContactResources extends JsonResource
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
            'email' => $this->contact->email,
            'phone' => $this->contact->phone,
            'owner_id' => $this->contact->owner_id,
            'entity' => new EntityFullResource($entity),
            'person' => $this->contact->person ? new ContactPersonResources($this->contact->person) : [
                'id' => null
            ],
            'position' => $this->contact->position
        ];
    }
}
