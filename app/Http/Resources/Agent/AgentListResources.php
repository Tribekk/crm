<?php

declare(strict_types=1);

namespace App\Http\Resources\Agent;

use App\Helpers\Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class AgentListResources
 *
 * Список агентов
 *
 * @mixin \Illuminate\Pagination\LengthAwarePaginator
 *
 * @package App\Http\Resources\Agent
 * @author yzen.dev
 */
class AgentListResources extends JsonResource
{
    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'currentPage' => $this->currentPage(),
            'lastPage' =>  $this->lastPage(),
            'total' => $this->total(),
            'itemsPerPage' => $this->perPage(),
            'isCurator' =>  auth()::user()->hasRole('curator'),
            'items' => AgentListItemResources::collection($this->getCollection()),
        ];
    }

}
