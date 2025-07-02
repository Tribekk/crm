<?php

namespace App\Models;

use App\Enums\PartnerTypeEnum;
use App\Enums\PlatformEnum;
use App\Models\Entity\Entity;
use App\Modules\Crm\Models\CrmDeal;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;

/**
 * @property string          $id                                    ИД
 * @property ?string         $name                                  Наименование
 * @property ?string         $position                              Должность
 * @property ?string         $last_name                             Фамилия
 * @property ?string         $first_name                            Имя
 * @property ?string         $middle_name                           Отчество
 * @property Carbon          $birth_date                            Дата рождения
 * @property string          $entity_id                             ИД Организации агента
 * @property PartnerTypeEnum $type                                  Тип: ФЛ или организация
 * @property PlatformEnum    $platform                              Источник
 * @property ?string         $contact_phone                         Телефон
 * @property ?string         $contact_email                         Email
 * @property ?string         $contact_site                          Сайт
 *
 * @property-read Collection<Entity>  $entities             Организации агента
 * @property-read Collection<CrmDeal> $deals                Сделки
 * @property-read Collection<User>    $managers             Менеджеры, за которыми закреплен агент
 */
class Agent extends Model
{
    use HasFactory, HasUuids;

    protected $casts = [
        'type' => PartnerTypeEnum::class,
        'source_type' => PlatformEnum::class,
    ];

    public function entity(): HasOne
    {
        return $this->hasOne(Entity::class, 'id', 'entity_id');
    }

    /**
     * @return BelongsToMany
     */
    public function entities(): BelongsToMany
    {
        return $this->belongsToMany(Entity::class, 'agent_entities');
    }

    public function deals(): BelongsToMany
    {
        return $this->belongsToMany(CrmDeal::class, 'crm_deal_agents', 'agent_id', 'deal_id');
    }

    public function managers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'agent_employees');
    }

    public function getAllowedContacts(User $user): Collection
    {
        $contacts = collect($this->morphMany(Contact::class, 'contactable')->get());
        if ($user->hasPermissionTo('agent.read.contact')) {
            return $contacts;
        }
        return $contacts->filter(function (Contact $contact) use ($user) {
            return empty($contact->owner_id) || $contact->owner_id === $user->id;
        });
    }
}
