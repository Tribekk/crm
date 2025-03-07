<?php

namespace App\Modules\Crm\Modules\Deal\Http\Resources;

use App\Helper\FormatterHelper;
use App\Modules\Tasks\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DealTaskResource extends JsonResource
{
    public function __construct(
        private readonly Task $task,
    )
    {
        parent::__construct($this->task);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->task->id,
            'status' => $this->task->status,
            'title' => $this->task->title,
            'message' => FormatterHelper::prepareHtmlText($this->task->message),
            'author_id' => $this->task->author_id,
            'responsible_id' => $this->task->responsible_id,
            'planned_date' => $this->task->planned_date,
        ];
    }
}
