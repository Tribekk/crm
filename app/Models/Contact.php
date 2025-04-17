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
 * @property string $id
 * @property string $contactable_id
 * @property string $contactable_type
 * @property ?string $fio
 * @property ?string $phone
 * @property ?string $email
 * @property array  $phones
 * @property array  $emails
 * @property string $position
 * @property string $owner_id
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read User              $owner          Владелец
 * @property-read CrmEntity|Agent   $contactable
 */
class Contact extends Model
{
    use HasFactory, HasUuids;

    protected $casts = [
        'phones' => 'array',
        'emails' => CastJsonArray::class,
    ];

    protected static function newFactory(): Factory
    {
        return ContactFactory::new();
    }

    public function owner(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'owner_id');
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
