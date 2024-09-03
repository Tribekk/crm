<?php

namespace App\Modules\Tasks\Http\Resources;

use App\Core\Http\Resources\ArrayBasedCollection;
use Illuminate\Pagination\LengthAwarePaginator;

class TaskListCollection extends ArrayBasedCollection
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
            'items' => $this->prepareItems($this->paginator->items()),
            'perPage' => $this->paginator->perPage(),
            'currentPage' => $this->paginator->currentPage(),
            'total' => $this->paginator->total(),
            'lastPage' => $this->paginator->lastPage(),
        ];
    }
}
