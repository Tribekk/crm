<?php

namespace App\Http\Resources\Bid\Discussion;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DiscussionMessageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     */
    public function toArray($request): array
    {
        return [
            'date' => $this->date,
            'files' => $this->files,
            'fio' => $this->fio,
            'message' => $this->message,
            'userId' => $this->userId,
            'viewedUsers' => $this->viewedUsers,
        ];
    }
}
