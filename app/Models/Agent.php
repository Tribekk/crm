<?php

namespace App\Models;

use App\Enums\PartnerTypeEnum;
use App\Enums\PlatformEnum;
use App\Helper\Helper;
use App\Models\Entity\Entity;
use App\Models\Traits\Contactable;
use App\Modules\Crm\Models\CrmDeal;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;

/**
 * @property string          $id                                    ИД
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
 * @property-read Entity     $entity                                Организация агента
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

    public function deals(): BelongsToMany
    {
        return $this->belongsToMany(CrmDeal::class, 'crm_deal_agents', 'agent_id', 'deal_id');
    }

    public function managers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'agent_employees');
    }

    public function getAgentName(): string
    {
        if ($this->type === PartnerTypeEnum::FL) {
            return Helper::uniteFio($this->first_name, $this->last_name, $this->middle_name);
        }
        return $this->entity->short_name ?? $this->entity->full_name ?? Helper::uniteFio($this->first_name, $this->last_name, $this->middle_name);
    }

    public function getAllowedContacts(User $user): Collection
    {
        if ($user->hasPermissionTo('agent.read.contact')) {
            return $this->morphMany(Contact::class, 'contactable')->get();
        }
        return $this->morphMany(Contact::class, 'contactable')
            ->whereNull('owner_id')
            ->orWhere('owner_id', $user->id)
            ->get();
    }

    private function contacts(): MorphMany
    {
        return $this->morphMany(Contact::class, 'contactable');
    }
}
