<?php

namespace App\Modules\Tasks\Http\Resources;

use App\Modules\Tasks\Enums\TaskStatus;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;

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
        $items = collect($this->paginator->items())->sort(function ($a, $b) {
            Log::info($a->message . ' ИИИ ' . $b->message);
            if (($a->status !== $b->status) && $a->status === TaskStatus::EXECUTING->value) {
                Log::info($a->message . ' раньше ' . $b->message);
                return -1;
            }
            if ($a->isUrgency === $b->isUrgency) {
                return 0;
            }
            return $a->isUrgency > $b->isUrgency ? -1 : 1;
        });
        return [
            'items' => TaskRawItemResource::collection($items),
            'perPage' => $this->paginator->perPage(),
            'currentPage' => $this->paginator->currentPage(),
            'total' => $this->paginator->total(),
            'lastPage' => $this->paginator->lastPage(),
        ];
    }
}
