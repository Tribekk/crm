<?php

declare(strict_types=1);

namespace App\Http\Resources\User;

use App\Enums\UserTypeEnum;
use App\Models\User;
use App\Models\User\UserMailSetting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class UserWithRoleResources
 *
 * @mixin User
 *
 * @package App\Http\Resources\User
 * @author  yzen.dev
 */
class UserMailSettingResources extends JsonResource
{
    public function __construct(
        private readonly UserMailSetting $setting
    )
    {
        parent::__construct($setting);
    }

    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'host' => $this->setting->host,
            'port' => $this->setting->port ?? 993,
            'password' => null
        ];
    }

}
