<?php

declare(strict_types=1);

namespace App\Http\Resources\Agent;

use App\Http\Resources\LogActivityUser\LogActivityUserResources;
use App\Models\Agent;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class AgentCollectionResources
 *
 * @package App\Http\Resources\Agent
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class AgentCollectionPaginateResources extends JsonResource
{
    public function __construct(
        private readonly LengthAwarePaginator $result
    )
    {
        parent::__construct($result);
    }

    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray(Request $request): array
    {
        return [
            'items' => AgentCollectionResources::collection($this->result->getCollection()),
            'currentPage' => $this->result->currentPage(),
            'lastPage' => $this->result->lastPage(),
            'total' => $this->result->total(),
            'itemsPerPage' => $this->result->perPage(),
        ];
    }

}
