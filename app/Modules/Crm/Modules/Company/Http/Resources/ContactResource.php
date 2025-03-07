<?php

namespace App\Modules\Crm\Modules\Company\Http\Resources;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContactResource extends JsonResource
{
    public function __construct(
        private readonly Contact $contact,
    )
    {
        parent::__construct($this->contact);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->contact->id,
            'fio' => $this->contact->fio,
            'emails' => $this->contact->emails,
            'phones' => $this->contact->phones,
            'position' => $this->contact->position,
        ];
    }
}
