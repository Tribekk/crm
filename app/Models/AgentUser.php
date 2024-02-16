<?php

namespace App\Models;

use App\Enums\AgentActivityEnum;
use App\Models\Bids\Bid;
use App\Models\Entity\Entity;
use App\Models\Traits\EventLogsTrait;
use App\Models\Traits\Taggable;
use Carbon\Carbon;
use App\Enums\BidTagsEnum;
use App\Enums\AgentStatusEnum;
use App\Enums\AgentPriorityStatusEnum;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\ChangeModelTrait;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Collection;
use Ramsey\Uuid\Uuid;

/**
 * Агент
 *
 * @property string                    $id                                            ID агента
 * @property integer                   $user_id                                       Пользователь
 * @property integer                   $manager_id                                    ID куратора
 * @property integer|AgentStatusEnum   $status                                        Статус активности агента
 * @property integer|AgentActivityEnum $activity                                      Признак активности агента
 * @property string                    $account_number                                Расчётный счёт
 * @property string                    $bank_account_number                           Корреспондентский счёт
 * @property string                    $bank_bik                                      БИК банка
 * @property string                    $bank_name                                     Наименование банка
 * @property string                    $based_on                                      Документ, на основании которого действует руководитель
 * @property string                    $fio                                           ФИО руководителя
 * @property string                    $last_name                                     Фамилия руководителя
 * @property string                    $first_name                                    Имя руководителя
 * @property string                    $middle_name                                   Отчество руководителя
 * @property string                    $position                                      Должность руководителя
 * @property string                    $taxation_system                               Система налогообложения
 *
 * @property-read User                 $user
 * @property-read Entity               $entity
 * @property-read null|User            $manager
 * @property-read Collection<Bid>      $bids                                          Заявки агента
 *
 * @method static Builder withReferralHash(string $hash)                     Агенты с указанным реф. хешем
 */
class AgentUser extends Model
{
    use HasFactory, SoftDeletes;
    use HasUuids, ChangeModelTrait, EventLogsTrait;

    /** @var bool */
    public $timestamps = false;

    /** @var array */
    protected $guarded = [];

    public array $ignoreAcvity = [
        'updated_at',
    ];

    /**
     * Основная информация агента
     *
     * @return BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Основная информация агента
     *
     * @return BelongsTo
     */
    public function entity()
    {
        return $this->belongsTo(Entity::class);
    }

    /**
     * Куратор
     *
     * @return BelongsTo
     */
    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }


    /**
     * Организация является ИП
     *
     * @return bool
     */
    public function isIP(): bool
    {
        return strlen($this->entity->inn) === 12;
    }

    /**
     * @return HasMany|Taggable
     */
    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class, 'user_id', 'user_id');
    }

    /**
     * Облагается ли деятельность НДС
     *
     * @return bool
     */
    public function hasNDS(): bool
    {
        return !empty($this->taxation_system) && $this->taxation_system !== 'УСН';
    }

    /**
     * Generate a new UUID for the model.
     */
    public function newUniqueId(): string
    {
        return Uuid::uuid7()->toString();
    }

    /**
     * Get the columns that should receive a unique identifier.
     *
     * @return array<int, string>
     */
    public function uniqueIds(): array
    {
        return ['id'];
    }
}
