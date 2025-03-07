<?php

namespace App\Modules\Crm\Modules\Boards\Http\Resources;

use App\Modules\Crm\Models\CrmBoard;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BoardResource extends JsonResource
{
    public function __construct(
        private readonly CrmBoard $board,
    )
    {
        parent::__construct($board);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->board->id,
            'title' => $this->board->title,
            'type' => $this->board->type,
            'states' => StateResource::collection($this->board->type->getStates()),
        ];
    }
}
