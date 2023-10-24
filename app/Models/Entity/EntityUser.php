<?php

namespace App\Models\Entity;

use Carbon\Carbon;
use App\Enums\UserTypeEnum;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Model;
use App\Models\AgentUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Admin
 *
 * @property int                     $id
 * @property integer                 $user_id   Пользователь
 * @property integer                 $entity_id Организация
 * @property-read \App\Models\User   $user      Пользователь
 * @property-read \App\Models\Entity $entity    Организация
 */
class EntityUser extends Model
{
    use HasFactory;

    protected $guarded = [];
    public $timestamps = false;

    /**
     * Основная информация администратора
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Информация об организации
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function entity()
    {
        return $this->belongsTo(Entity::class);
    }

}
