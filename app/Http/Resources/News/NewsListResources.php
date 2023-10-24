<?php

declare(strict_types=1);

namespace App\Http\Resources\News;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class NewsListResources
 *
 * Список новостей
 *
 * @mixin \Illuminate\Pagination\LengthAwarePaginator
 *
 * @package App\Http\Resources
 * @author yzen.dev
 */
class NewsListResources extends JsonResource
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
            'items' => NewsListItemResources::collection($this->getCollection())
        ];
    }
    
}
