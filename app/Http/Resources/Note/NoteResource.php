<?php

declare(strict_types=1);

namespace App\Http\Resources\Note;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class Note
 *
 * Информация о уведомление
 *
 * @mixin \App\Models\ModelNote
 * @package App\Http\Resources\Note
 * @author  yzen.dev
 */
class NoteResource extends JsonResource
{
    /**
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'createdAt' => Carbon::parse($this->created_at)->format('Y-m-d H:i:s'),
            'user' => $this->user->only(['type', 'fio']),
            'note' => $this->note,
        ];
    }
    
}
