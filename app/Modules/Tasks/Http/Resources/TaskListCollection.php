<?php

namespace App\Modules\Tasks\Http\Resources;

use App\Modules\Tasks\Enums\TaskStatus;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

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
            'items' => TaskRawItemResource::collection($this->sort(collect($this->paginator->items()))),
            'perPage' => $this->paginator->perPage(),
            'currentPage' => $this->paginator->currentPage(),
            'total' => $this->paginator->total(),
            'lastPage' => $this->paginator->lastPage(),
        ];
    }

    /**
     * @param Collection $items
     *
     * @return Collection
     */
    private function sort(Collection $items): Collection
    {
        return $items->sort(function ($a, $b) {
            if ($a->isUrgency === $b->isUrgency) {
                $statusA = TaskStatus::from($a->status);
                $statusB = TaskStatus::from($b->status);
                if ($statusA->getPriority() === $statusB->getPriority()) {
                    return 0;
                }
                return $statusA->getPriority() > $statusB->getPriority() ? 1 : -1;
            }
            return $a->isUrgency > $b->isUrgency ? -1 : 1;
        });
    }
}
