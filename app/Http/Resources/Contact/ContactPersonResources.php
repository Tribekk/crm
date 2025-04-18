<?php

declare(strict_types=1);

namespace App\Http\Resources\Contact;

use App\Models\Person;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class ContactPersonResources
 *
 * @package App\Http\Resources\Contact
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class ContactPersonResources extends JsonResource
{
    public function __construct(
        private readonly ?Person $person
    )
    {
        parent::__construct($person);
    }

    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->person->id,
            'birth_date' => $this->person->birth_date ?? null,
            'address' => $this->person->address ?? null,
        ];
    }

}
