<?php

declare(strict_types=1);

namespace App\Http\Resources\Note;

use App\Models\ModelNote;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class Note
 *
 * Информация о уведомление
 *
 * @mixin ModelNote
 * @package App\Http\Resources\Note
 * @author  yzen.dev
 */
class NoteResource extends JsonResource
{
    /**
     * @param Request $request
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
