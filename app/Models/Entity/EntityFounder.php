<?php

namespace App\Models\Entity;

use App\Models\Person;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property string      $id
 * @property string      $entity_id                              Организация
 * @property string      $person_id                              ФЛ
 * @property float       $share                                  Доля
 * @property boolean     $is_deleted                             Учредитель был удален
 *
 * @property-read Person $person                                 Учредитель
 */
class EntityFounder extends Model
{
    use HasUuids, HasFactory;

    protected $table = 'entity_founders';

    protected $guarded = ['id'];

    protected $with = ['person'];

    protected $casts = [
        'share' => 'float',
    ];

    public function person(): HasOne
    {
        return $this->hasOne(Person::class, 'id', 'person_id');
    }
}
