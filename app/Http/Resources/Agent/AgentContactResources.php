<?php

declare(strict_types=1);

namespace App\Http\Resources\Agent;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class AgentContactResources
 *
 * @package App\Http\Resources\Agent
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class AgentContactResources extends JsonResource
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
        return [
            'id' => $this->contact->id,
            'fio' => $this->contact->fio,
            'phone' => $this->contact->phone,
            'email' => $this->contact->email,
            'ownerId' => $this->contact->owner_id,
        ];
    }

}
