<?php

namespace App\Modules\Tasks\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TasksListCursorResource extends JsonResource
{
    public function __construct(
        private readonly array $item,
    )
    {
        parent::__construct($item);
    }

    public function toArray(Request $request): array
    {
        return [
            'status' => $this->item['status'],
            'tasks' => TasksItemCursorResource::collection($this->item['tasks']->items()),
            'has_pages' => $this->item['tasks']->hasPages(),
            'has_more_pages' => $this->item['tasks']->hasMorePages(),
            'on_first_page' => $this->item['tasks']->onFirstPage(),
            'on_last_page' => $this->item['tasks']->onLastPage(),
            'per_page' => $this->item['tasks']->perPage(),
            'next' => $this->item['tasks']->onLastPage() ? null : $this->item['tasks']->nextCursor()->encode(),
            'previous' => $this->item['tasks']->onFirstPage() ? null : $this->item['tasks']->previousCursor()->encode(),
            'cursor' => $this->item['tasks']->onFirstPage() ? null : $this->item['tasks']->cursor()->encode(),
        ];
    }
}
