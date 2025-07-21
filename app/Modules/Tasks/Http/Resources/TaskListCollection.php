<?php

namespace App\Modules\Tasks\Http\Resources;

use App\Modules\Tasks\Enums\TaskStatus;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class TaskListCollection extends JsonResource
{
    public function __construct(
        private readonly array $request,
    )
    {
        parent::__construct($request);
    }

    public function toArray($request): array
    {
        return [
            'items' => TaskRawItemResource::collection($this->sort(collect($this->request['items']))),
            'perPage' => $this->request['perPage'],
            'currentPage' => $this->request['currentPage'],
            'total' => $this->request['total'],
            'lastPage' => $this->request['lastPage'],
            'stat' => $this->request['stat'],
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
