<?php

declare(strict_types=1);

namespace App\Http\Resources\Notification;

use Carbon\Carbon;
use App\Enums\NotificationTagEnum;
use Illuminate\Support\Facades\Notification;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class NotificationResources
 *
 * Информация о уведомление
 *
 * @mixin \App\Models\DatabaseNotification
 * @package App\Http\Resources\Notification
 * @author  yzen.dev
 */
class NotificationResources extends JsonResource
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
            'title' => $this->data['title'] ?? null,
            'message' => $this->data['message'] ?? null,
            'object' => $this->data['object'] ?? null,
            'type' => $this->data['type'] ?? null,
            'action' => $this->data['action'] ?? null,
            'meta' => $this->data['meta'] ?? null,
            'tag' => NotificationTagEnum::getTagByNotification($this->type),
            'createdAt' => Carbon::parse($this->created_at)->format('Y-m-d H:m:s'),
            'readAt' => $this->read_at,
        ];
    }
    
}
