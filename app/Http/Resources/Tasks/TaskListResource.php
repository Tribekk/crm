<?php

namespace App\Http\Resources\Tasks;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;

class TaskListResource extends JsonResource
{
    public function __construct(
        private readonly LengthAwarePaginator $paginator,
    )
    {
        parent::__construct($this->paginator);
    }

    public function toArray($request): array
    {
        $items = [];
        foreach ($this->paginator->items() as $record) {
            $item = [];
            foreach ((array)$record as $key => $value) {
                Arr::set($item, $key, $value);
            }
            $items[] = $item;
        }

        return [
            'items' => $items,
            'perPage' => $this->paginator->perPage(),
            'currentPage' => $this->paginator->currentPage(),
            'total' => $this->paginator->total(),
            'lastPage' => $this->paginator->lastPage(),
        ];
    }
}
