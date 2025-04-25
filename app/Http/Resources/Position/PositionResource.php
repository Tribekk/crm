<?php

namespace App\Http\Resources\Position;

use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PositionResource extends JsonResource
{
    public function __construct(
        private readonly Position $position
    )
    {
        parent::__construct($position);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->position->id,
            'title' => $this->position->title,
            'isManager' => $this->position->is_manager,
            'isAnalyst' => $this->position->is_analyst,
            'isCurator' => $this->position->is_curator,
            'isAnalystBo' => $this->position->is_analyst_bo,
            'isCuratorBo' => $this->position->is_curator_bo,
        ];
    }
}
