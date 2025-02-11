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
 * @property string|null $position                               Должность
 * @property string|null $power_document                         Документ, подтверждающий полномочия
 *
 * @property-read Person $person                                 Директор
 */
class EntityDirector extends Model
{
    use HasUuids, HasFactory;

    protected $table = 'entity_directors';

    protected $guarded = ['id'];

    protected $with = ['person'];

    public function person(): HasOne
    {
        return $this->hasOne(Person::class, 'id', 'person_id');
    }
}
