<?php

namespace App\Http\Resources\Entity;

use Illuminate\Http\Resources\Json\JsonResource;

class PersonFullResource extends JsonResource
{
    /**
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        /** @var \App\Models\Entity\Person $person */
        $person = $this->resource;

        if ($person === null) {
            return [];
        }

        $result = $person->toArray();

        $result['birth_place'] = $result['birth_place']['str'] ?? $result['birth_place']['strOrigin'] ?? null;

        return $result;
    }
}
