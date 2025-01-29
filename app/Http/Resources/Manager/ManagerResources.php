<?php

declare(strict_types=1);

namespace App\Http\Resources\Manager;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class ManagerResources
 *
 * Информация о кураторе
 *
 * @mixin User
 *
 * @package App\Http\Resources\API
 * @author  yzen.dev
 */
class ManagerResources extends JsonResource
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
            'fio' => $this->fio,
            'email' => $this->email,
            'phone' => $this->phone,
        ];
    }

}
