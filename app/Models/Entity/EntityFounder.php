<?php

namespace App\Models\Entity;

use App\Enums\FounderTypeEnum;
use App\Models\Person;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property string             $id
 * @property string             $entity_id                              Организация
 * @property string             $founderable_id                         ИД физического лица или компании
 * @property string             $founderable_type                       Тип: ФЛ или компания
 * @property float              $share                                  Доля
 * @property FounderTypeEnum    $type                                   Тип учредителя
 * @property boolean            $is_deleted                             Учредитель был удален
 *
 * @property-read Person|null   $person                                 ФЛ
 * @property-read Entity|null   $company                                ЮЛ/ИП
 */
class EntityFounder extends Model
{
    use HasUuids, HasFactory;

    protected $table = 'entity_founders';

    protected $guarded = ['id'];

    protected $casts = [
        'share' => 'float',
        'type' => FounderTypeEnum::class,
    ];

    /**
     * @return MorphTo
     */
    public function founderable(): MorphTo
    {
        return $this->morphTo();
    }

    public function type(): FounderTypeEnum
    {
        return $this->type;
    }

    public function isPerson(): bool
    {
        return $this->founderable instanceof Person;
    }

    public function isCompany(): bool
    {
        return $this->founderable instanceof Entity;
    }

    public function person(): Person|null
    {
        $person = $this->founderable instanceof Person ? $this->founderable : null;
        return $person;
    }

    public function company(): Entity|null
    {
        $company = $this->founderable instanceof Entity ? $this->founderable : null;
        return $company;
    }
}
