<?php

namespace App\Models\User;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string      $id                   ID
 * @property string      $user_id              Пользователь
 * @property string|null $host                 Хост
 * @property string|null $port                 Порт
 * @property string|null $password             Пароль
 *
 */
class UserMailSetting extends Model
{
    use HasUuids;

    /**
     * @return bool
     */
    public function isEmpty(): bool
    {
        return empty($this->host)
            || empty($this->port)
            || empty($this->password);
    }
}
