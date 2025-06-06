<?php

namespace App\Modules\Crm\Modules\Deal\Http\Resources;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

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
        /** @var User $user */
        $user = Auth::user();
        return [
            'id' => $this->contact->id,
            'fio' => $this->contact->fio,
            'email' => $this->contact->email,
            'phone' => $this->contact->phone,
            'isOwner' => empty($this->contact->owner_id) || $this->contact->owner_id === $user->id,
        ];
    }
}
