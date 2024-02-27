<?php

namespace App\Http\Resources\Notification;

use App\Models\User;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationSettingsResource extends JsonResource
{
    public function toArray($request): array
    {
        /** @var User $user */
        $user = $this->resource;
        return [
            'receive_email' => $user->receive_email,
            'document_request' => $user->notification_settings['document_request'] ?? false,
            'statuses' => $user->notification_settings['statuses'] ?? [],
            'new_message' => $user->notification_settings['new_message'] ?? false,
            'agent_registered' => $user->notification_settings['agent_registered'] ?? false,
        ];
    }
}
