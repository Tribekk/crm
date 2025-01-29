<?php

namespace App\Http\Resources\Entity;

use App\Models\Entity\Person;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PersonFullResource extends JsonResource
{
    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        /** @var Person $person */
        $person = $this->resource;

        if ($person === null) {
            return [];
        }

        $result = $person->toArray();

        $result['birth_place'] = $result['birth_place']['str'] ?? $result['birth_place']['strOrigin'] ?? null;

        return $result;
    }
}
