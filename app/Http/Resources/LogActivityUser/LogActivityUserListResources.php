<?php

declare(strict_types=1);

namespace App\Http\Resources\LogActivityUser;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class LogActivityUserListResources
 *
 * Список заявок
 *
 * @mixin User
 * @mixin LengthAwarePaginator
 *
 * @package App\Http\Resources
 * @author  yzen.dev
 */
class LogActivityUserListResources extends JsonResource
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
            'lastPage' => $this->lastPage(),
            'total' => $this->total(),
            'itemsPerPage' => $this->perPage(),
            'items' => LogActivityUserResources::collection($this->getCollection()),
        ];
    }

}
