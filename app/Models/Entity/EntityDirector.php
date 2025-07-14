<?php

namespace App\Models\Entity;

use App\Enums\FounderTypeEnum;
use App\Models\Person;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property string      $id
 * @property string      $entity_id                              Организация
 * @property string      $directorable_id                        ИД физического лица или компании
 * @property string      $directorable_type                      Тип: ФЛ или компания
 * @property string|null $position                               Должность
 * @property string|null $power_document                         Документ, подтверждающий полномочия
 *
 * @property-read MorphTo $directorable
 */
class EntityDirector extends Model
{
    use HasUuids, HasFactory;

    protected $table = 'entity_directors';

    protected $guarded = ['id'];

    /**
     * @return MorphTo
     */
    public function directorable(): MorphTo
    {
        return $this->morphTo();
    }

    public function type(): FounderTypeEnum
    {
        return $this->directorable instanceof Person
            ? FounderTypeEnum::PERSON
            : FounderTypeEnum::COMPANY;
    }

    public function isPerson(): bool
    {
        return $this->directorable instanceof Person;
    }

    public function isCompany(): bool
    {
        return $this->directorable instanceof Entity;
    }

    public function person(): Person|null
    {
        $person = $this->directorable instanceof Person ? $this->directorable : null;
        return $person;
    }

    public function company(): Entity|null
    {
        $company = $this->directorable instanceof Entity ? $this->directorable : null;
        return $company;
    }

    /**
     * @return string
     */
    public function getFullName(): string
    {
        if ($this->isPerson()) {
            return $this->person()->getFullNameAttribute();
        }
        return $this->company()->full_name;
    }
}
