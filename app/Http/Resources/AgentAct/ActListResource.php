<?php

namespace App\Http\Resources\AgentAct;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class ActListResource
 *
 * @mixin LengthAwarePaginator
 *
 * @package App\Http\Resources\AgentAct
 */
class ActListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'currentPage' => $this->currentPage(),
            'lastPage' => $this->lastPage(),
            'total' => $this->total(),
            'itemsPerPage' => $this->perPage(),
            'items' => AgentActResource::collection($this->getCollection()),
        ];
    }
}
