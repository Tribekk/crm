<?php

namespace App\Modules\Tasks\Http\Resources;

use App\Helpers\ArrayDotBasedConverter;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;

class TaskListCollection extends JsonResource
{
    public function __construct(
        private readonly LengthAwarePaginator $paginator,
    )
    {
        parent::__construct($this->paginator);
    }

    public function toArray($request): array
    {
        return [
            'items' => TaskRawItemResource::collection($this->paginator->items()),
            'perPage' => $this->paginator->perPage(),
            'currentPage' => $this->paginator->currentPage(),
            'total' => $this->paginator->total(),
            'lastPage' => $this->paginator->lastPage(),
        ];
    }
}
