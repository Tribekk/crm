<?php

declare(strict_types=1);

namespace App\Http\Resources\LogActivityUser;

use App\Helpers\Helper;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class LogActivityUserListResources
 *
 * Список заявок
 *
 * @mixin \App\Models\User
 * @mixin \Illuminate\Pagination\LengthAwarePaginator
 *
 * @package App\Http\Resources
 * @author yzen.dev
 */
class LogActivityUserListResources extends JsonResource
{
    /**
     * @param \Illuminate\Http\Request $request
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
            'items' => LogActivityUserResources::collection($this->getCollection()),
        ];
    }
    
}
