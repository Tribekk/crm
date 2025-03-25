<?php

namespace App\Models;

use App\Models\Entity\Entity;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property string      $id                                ИД
 * @property ?string     $position                          Должность
 * @property ?string     $last_name                         Фамилия
 * @property ?string     $first_name                        Имя
 * @property ?string     $middle_name                       Отчество
 * @property Carbon      $birth_date                        Дата рождения
 * @property string      $entity_id                         ИД Организации агента
 *
 * @property-read Entity $entity                            Организация агента
 */
class Agent extends Model
{
    use HasFactory, HasUuids;

    public function entity(): HasOne
    {
        return $this->hasOne(Entity::class, 'id', 'entity_id');
    }
}
