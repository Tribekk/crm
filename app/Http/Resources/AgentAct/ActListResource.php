<?php

namespace App\Http\Resources\AgentAct;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class ActListResource
 *
 * @mixin \Illuminate\Pagination\LengthAwarePaginator
 *
 * @package App\Http\Resources\AgentAct
 */
class ActListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function toArray($request)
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
