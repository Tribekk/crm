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
            'receive_email_sub' => $user->receive_email_sub,
            'yocoins' => $user->notification_settings['yocoins'] ?? false,
            'statuses' => $user->notification_settings['statuses'] ?? [],
            'new_message' => $user->notification_settings['new_message'] ?? false,
            'agent_changed_data' => $user->notification_settings['agent_changed_data'] ?? false,
            'push_notifications' => $user->notification_settings['push_notifications'] ?? false
        ];
    }
}
