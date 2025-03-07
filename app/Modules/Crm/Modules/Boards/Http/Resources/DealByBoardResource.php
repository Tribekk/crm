<?php

namespace App\Modules\Crm\Modules\Boards\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;

class DealByBoardResource extends JsonResource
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
            'state' => $this->item['state'],
            'deals' => DealResource::collection($this->item['deals']->items()),
            'has_pages' => $this->item['deals']->hasPages(),
            'has_more_pages' => $this->item['deals']->hasMorePages(),
            'on_first_page' => $this->item['deals']->onFirstPage(),
            'on_last_page' => $this->item['deals']->onLastPage(),
            'per_page' => $this->item['deals']->perPage(),
            'next' => $this->item['deals']->onLastPage() ? null : $this->item['deals']->nextCursor()->encode(),
            'previous' => $this->item['deals']->onFirstPage() ? null : $this->item['deals']->previousCursor()->encode(),
            'cursor' => $this->item['deals']->onFirstPage() ? null : $this->item['deals']->cursor()->encode(),
        ];
    }
}
