<?php

namespace App\Models\Entity;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Admin
 *
 * @property int         $id
 * @property integer     $user_id   Пользователь
 * @property integer     $entity_id Организация
 * @property-read User   $user      Пользователь
 * @property-read Entity $entity    Организация
 */
class EntityUser extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $guarded = [];

    /**
     * Основная информация администратора
     *
     * @return BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Информация об организации
     *
     * @return BelongsTo
     */
    public function entity()
    {
        return $this->belongsTo(Entity::class);
    }

}
