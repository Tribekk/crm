<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Enums\WidgetEnum;
use App\Models\User;
use App\Service\Broadcast\BroadcastCentrifugoService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * Class UserResources
 *
 * Информация об авторизованном пользователе
 *
 * @mixin User
 *
 * @package App\Http\Resources
 * @author  yzen.dev
 */
class AuthUserResources extends JsonResource
{
    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        $data = [
            'id' => $this->id,
            'fioStr' => $this->fio,
            'lastName' => $this->last_name,
            'firstName' => $this->first_name,
            'middleName' => $this->middle_name,
            'timezone' => $this->timezone,
            'email' => $this->email,
            'phone' => $this->phone,
            'isBlocked' => $this->is_blocked,
            'departmentId' => $this->department_id,
            'departmentName' => $this->department->title ?? '',
            'position' => $this->position ? [
                'title' => $this->position,
                'isCurator' => ($this->position->is_curator || $this->position->is_curator_bo)
            ] : null,
            'widgets' => $this->widgets->filter(fn (User\UserWidget $widget) => WidgetEnum::tryFrom($widget->widget))
                ->map(fn(User\UserWidget $widget) => [
                    'name' => $widget->widget,
                    'size' => $widget->size,
                ]),
            'notificationsSettingList' => $this->notifications ?? []
        ];
        $data['role'] = $this->getRoleNames();
        $data['permissions'] = $this->getAllPermissions()->pluck('name');
        $userId = $this->id;
        $broadcastTokens = (new BroadcastCentrifugoService())->getBroadcastTokens($userId);
        $data['broadcastPublicToken'] = $broadcastTokens['public'];
        $data['broadcastPrivateToken'] = $broadcastTokens['private'];

        return $data;
    }
}
