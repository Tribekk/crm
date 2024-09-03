<?php

namespace App\Modules\Tasks\Http\Resources;

use App\Crm\Models\CrmCompany;
use App\Crm\Models\CrmDeal;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskTargetResource extends JsonResource
{
    public function __construct(
        private readonly Model $model
    )
    {
        parent::__construct($this->model);
    }

    public function toArray(Request $request): array
    {
        if ($this->model instanceof CrmDeal) {
            return [
                'id' => $this->model->id,
                'boardId' => $this->model->board_id,
                'title' => $this->model->title,
                'type' => 'deal',
            ];
        }

        if ($this->model instanceof CrmCompany) {
            return [
                'id' => $this->model->id,
                'title' => $this->model->entity->short_name ?? $this->model->entity->full_name,
                'type' => 'company',
            ];
        }

        return [];
    }
}
