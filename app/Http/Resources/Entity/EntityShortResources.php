<?php

declare(strict_types=1);

namespace App\Http\Resources\Entity;

use App\Models\Entity\Entity;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class EntityShortResources
 *
 * Сокращенная информация о организации
 *
 * @mixin Entity
 *
 * @package App\Http\Resources\API
 * @author  yzen.dev
 */
class EntityShortResources extends JsonResource
{
    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'inn' => $this->inn,
            'shortName' => $this->short_name,
        ];

    }

}
