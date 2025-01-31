<?php

namespace App\Crm\Modules\Base\Http\Resources\History;

use App\Crm\Models\CrmComment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    public function __construct(
        private readonly CrmComment $crmComment,
    )
    {
        parent::__construct($this->crmComment);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->crmComment->id,
            'event' => 'comment',
            'message' => preg_replace("/\r\n|\r|\n/", '<br/>', $this->crmComment->message),
            'createdAt' => $this->crmComment->created_at,
            'user' => [
                'id' => $this->crmComment->user->id,
                'fio' => $this->crmComment->user->fio,
            ]
        ];
    }
}
