<?php

namespace App\Models;

use App\Models\Casts\CastJsonArray;
use App\Modules\Crm\Models\CrmEntity;
use Carbon\Carbon;
use Database\Factories\ContactFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property string               $id
 * @property string               $contactable_id
 * @property string               $contactable_type
 * @property ?string              $fio
 * @property ?string              $phone
 * @property ?string              $email
 * @property ?string              $owner_id
 * @property Carbon               $created_at
 * @property Carbon               $updated_at
 * @property ?string              $person_id
 * @property ?string              $position
 *
 * @property-read User            $owner          Владелец
 * @property-read Person          $person         ФЛ
 * @property-read CrmEntity|Agent $contactable
 */
class Contact extends Model
{
    use HasFactory, HasUuids;

    protected static function newFactory(): Factory
    {
        return ContactFactory::new();
    }

    public function owner(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'owner_id');
    }

    public function person(): HasOne
    {
        return $this->hasOne(Person::class, 'id', 'person_id');
    }

    /**
     * Объект контакта
     *
     * @return MorphTo
     */
    public function contactable(): MorphTo
    {
        return $this->morphTo();
    }
}
