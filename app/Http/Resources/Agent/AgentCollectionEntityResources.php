<?php

declare(strict_types=1);

namespace App\Http\Resources\Agent;

use App\Models\Entity\Entity;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class AgentCollectionResources
 *
 * @package App\Http\Resources\Agent
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class AgentCollectionEntityResources extends JsonResource
{
    public function __construct(
        private readonly Entity $entity
    )
    {
        parent::__construct($entity);
    }

    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->entity->id,
            'short_name' => $this->entity->short_name,
            'inn' => $this->entity->inn,
        ];
    }

}
