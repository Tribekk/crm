<?php

namespace App\Modules\Crm\Modules\Company\Http\Resources;

use App\Models\Entity\Entity;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EntityResource extends JsonResource
{
    public function __construct(
        private readonly Entity $entity
    )
    {
        parent::__construct($entity);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->entity->id,
            'fullName' => $this->entity->full_name,
            'inn' => $this->entity->inn,
            'ogrn' => $this->entity->ogrn,
        ];
    }
}
