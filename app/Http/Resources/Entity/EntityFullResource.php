<?php

declare(strict_types=1);

namespace App\Http\Resources\Entity;

use App\Helpers\Helper;
use App\Models\Entity\Entity;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class EntityFullResource
 *
 * Информация о заявке
 *
 *
 * @package App\Http\Resources\API
 * @author  yzen.dev
 */
class EntityFullResource extends JsonResource
{
    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        /** @var Entity $entity */
        $entity = $this->resource;
        $result = $entity->toArray();
        if (Helper::isUL($entity->inn)) {
            $result['director'] = new PersonFullResource($entity->director);
        } else {
            $result['director'] = new PersonFullResource(null);
        }
        $result['signer'] = new PersonFullResource($entity->signer);
        return $result;
    }

}
