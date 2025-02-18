<?php

namespace App\Models\User;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * @property string      $id                   ID
 * @property string      $user_id              Пользователь
 * @property string|null $host                 Хост
 * @property string|null $port                 Порт
 * @property string|null $password             Пароль
 *
 */
class UserMailSetting extends Authenticatable
{
    use HasUuids;
}
